<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StoreWebsite;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\AuthHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Tampilkan halaman Admin Merchant (/admin): manajemen user merchant.
     */
    public function index(Request $request): View
    {
        return $this->renderPanel($request, 'merchant');
    }

    /**
     * Tampilkan halaman Admin Root (/admin-root): akses seluruh menu dan manajemen seluruh user termasuk admin.
     */
    public function rootIndex(Request $request): View
    {
        return $this->renderPanel($request, 'root');
    }

    /**
     * Render panel admin sesuai mode ('merchant' atau 'root').
     */
    protected function renderPanel(Request $request, string $panelMode): View
    {
        $activeTab = $request->input('tab', 'users');
        $isRootPanel = $panelMode === 'root';

        // Statistik Keseluruhan Sistem
        $stats = [
            'total_users' => $isRootPanel ? User::count() : User::where('role', 'user')->count(),
            'total_admin_roots' => User::where('role', 'admin_root')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_sellers' => User::where('role', 'user')->count(),
            'total_products' => Product::count(),
            'total_active_products' => Product::where('is_active', true)->count(),
            'total_transactions' => Transaction::count(),
            'total_paid_transactions' => Transaction::where('status', 'paid')->count(),
            'total_revenue' => Transaction::where('status', 'paid')->sum('total_amount'),
            'total_wallet_balance' => Wallet::sum('balance'),
            'total_stores' => StoreWebsite::count(),
        ];

        // 1. Data Tab Users (Management User)
        $usersQuery = User::withCount(['products', 'sellerTransactions'])
            ->with('wallet')
            ->latest();

        // Pada panel /admin (merchant), tampilkan khusus user merchant (role = 'user')
        if (!$isRootPanel) {
            $usersQuery->where('role', 'user');
        }

        if ($searchUser = $request->input('search_user')) {
            $usersQuery->where(function ($q) use ($searchUser) {
                $q->where('nama', 'like', "%{$searchUser}%")
                  ->orWhere('username', 'like', "%{$searchUser}%")
                  ->orWhere('email', 'like', "%{$searchUser}%")
                  ->orWhere('id_users', 'like', "%{$searchUser}%")
                  ->orWhere('id_toko', 'like', "%{$searchUser}%")
                  ->orWhere('nama_toko', 'like', "%{$searchUser}%");
            });
        }

        if ($isRootPanel && ($roleFilter = $request->input('role_filter'))) {
            $usersQuery->where('role', $roleFilter);
        }

        $users = $usersQuery->paginate(15, ['*'], 'users_page')->withQueryString();

        // 2. Data Tab Products (Semua Produk)
        $productsQuery = Product::with(['user', 'storeWebsite'])->latest();

        if ($searchProduct = $request->input('search_product')) {
            $productsQuery->where(function ($q) use ($searchProduct) {
                $q->where('name', 'like', "%{$searchProduct}%")
                  ->orWhere('slug', 'like', "%{$searchProduct}%");
            });
        }

        if ($request->has('product_status') && $request->input('product_status') !== '') {
            $productsQuery->where('is_active', filter_var($request->input('product_status'), FILTER_VALIDATE_BOOLEAN));
        }

        $products = $productsQuery->paginate(15, ['*'], 'products_page')->withQueryString();

        // 3. Data Tab Transactions (Semua Transaksi)
        $transactionsQuery = Transaction::with(['seller', 'items.product', 'latestPayment'])->latest();

        if ($searchTrx = $request->input('search_trx')) {
            $transactionsQuery->where(function ($q) use ($searchTrx) {
                $q->where('invoice_number', 'like', "%{$searchTrx}%")
                  ->orWhere('buyer_email', 'like', "%{$searchTrx}%")
                  ->orWhere('value->customer_name', 'like', "%{$searchTrx}%");
            });
        }

        if ($statusFilter = $request->input('trx_status')) {
            $transactionsQuery->where('status', $statusFilter);
        }

        $transactions = $transactionsQuery->paginate(15, ['*'], 'trx_page')->withQueryString();

        // 4. Data Tab Wallets (Semua Wallet & Saldo)
        $wallets = Wallet::with('user')->orderByDesc('balance')->paginate(15, ['*'], 'wallets_page')->withQueryString();

        // 5. Data Tab Stores (Semua Toko Website)
        $stores = StoreWebsite::with('user')->latest()->paginate(15, ['*'], 'stores_page')->withQueryString();

        $routePrefix = $isRootPanel ? 'admin.root' : 'admin';

        return view('admin.index', compact(
            'activeTab',
            'panelMode',
            'isRootPanel',
            'routePrefix',
            'stats',
            'users',
            'products',
            'transactions',
            'wallets',
            'stores'
        ));
    }

    /**
     * Buat akun user/admin baru (Khusus Admin Root).
     */
    public function storeUser(Request $request): RedirectResponse
    {
        $actor = Auth::user();
        if (!$actor || !$actor->isAdminRoot()) {
            abort(403, 'Hanya Admin Root yang memiliki izin untuk menambahkan akun admin.');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:100', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'string', Rule::in(['user', 'admin'])],
            'nama_toko' => ['nullable', 'string', 'max:150'],
            'id_toko' => ['nullable', 'string', 'max:50', 'unique:users,id_toko'],
        ]);

        $idUsers = AuthHelper::generateUserId();
        $idToko = !empty($validated['id_toko'])
            ? strtoupper(trim($validated['id_toko']))
            : AuthHelper::generateStoreId();

        $namaToko = !empty($validated['nama_toko'])
            ? trim($validated['nama_toko'])
            : 'Toko ' . trim($validated['nama']);

        $newUser = User::create([
            'id_users' => $idUsers,
            'id_toko' => $idToko,
            'nama_toko' => $namaToko,
            'nama' => trim($validated['nama']),
            'username' => strtolower(trim($validated['username'])),
            'email' => strtolower(trim($validated['email'])),
            'password' => $validated['password'],
            'role' => $validated['role'],
            'key' => null,
            'value' => null,
        ]);

        $newUser->storeWebsites()->create([
            'uuid' => (string) Str::uuid(),
            'store_name' => $namaToko,
            'slug' => Str::slug($namaToko) . '-' . strtolower(substr($idToko, 5)),
            'is_published' => true,
            'value' => [
                'id_toko' => $idToko,
                'theme' => 'default',
            ],
        ]);

        return redirect()->route($this->getPanelRouteName(), ['tab' => 'users'])
            ->with('success', "Akun {$newUser->role} '{$newUser->nama}' ({$newUser->id_users}) berhasil dibuat.");
    }

    /**
     * Update data user oleh Admin / Admin Root.
     */
    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $actor = Auth::user();
        $this->authorizeUserManagement($actor, $user, 'mengubah');

        $allowedRoles = ($actor->isAdminRoot() && $user->id === $actor->id)
            ? ['admin_root']
            : ['user', 'admin'];

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'username' => ['required', 'string', 'max:100', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'string', Rule::in($allowedRoles)],
            'nama_toko' => ['nullable', 'string', 'max:150'],
            'id_toko' => ['nullable', 'string', 'max:50'],
            'template' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $updateData = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'username' => strtolower($validated['username']),
            'role' => $validated['role'],
            'nama_toko' => !empty($validated['nama_toko']) ? $validated['nama_toko'] : null,
            'id_toko' => !empty($validated['id_toko']) ? $validated['id_toko'] : null,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        if ($request->has('template')) {
            $user->setTemplate((string) $request->input('template'));
        }

        return redirect()->route($this->getPanelRouteName(), ['tab' => 'users'])
            ->with('success', "Data pengguna '{$user->nama}' ({$user->id_users}) berhasil diperbarui.");
    }

    /**
     * Regenerate security key user oleh Admin / Admin Root.
     */
    public function regenerateKey(User $user): RedirectResponse
    {
        $actor = Auth::user();
        $this->authorizeUserManagement($actor, $user, 'mengatur ulang security key');

        $keyData = AuthHelper::generateLoginKey($user->username);
        $user->key = $keyData['hashed_key'];
        $user->save();

        return redirect()->route($this->getPanelRouteName(), ['tab' => 'users'])
            ->with('success', "Security key untuk user '{$user->username}' berhasil digenerate ulang.");
    }

    /**
     * Hapus user oleh Admin / Admin Root.
     */
    public function destroyUser(User $user): RedirectResponse
    {
        $actor = Auth::user();

        if ($user->id === $actor->id) {
            return redirect()->route($this->getPanelRouteName(), ['tab' => 'users'])
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang Anda gunakan.');
        }

        $this->authorizeUserManagement($actor, $user, 'menghapus');

        $nama = $user->nama;
        $user->delete();

        return redirect()->route($this->getPanelRouteName(), ['tab' => 'users'])
            ->with('success', "User '{$nama}' berhasil dihapus dari sistem.");
    }

    /**
     * Toggle status aktif/nonaktif produk oleh Admin / Admin Root.
     */
    public function toggleProduct(Product $product): RedirectResponse
    {
        $product->is_active = !$product->is_active;
        $product->save();

        $statusStr = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route($this->getPanelRouteName(), ['tab' => 'products'])
            ->with('success', "Produk '{$product->name}' berhasil {$statusStr}.");
    }

    /**
     * Hapus produk oleh Admin / Admin Root.
     */
    public function destroyProduct(Product $product): RedirectResponse
    {
        $name = $product->name;
        $product->delete();

        return redirect()->route($this->getPanelRouteName(), ['tab' => 'products'])
            ->with('success', "Produk '{$name}' berhasil dihapus oleh admin.");
    }

    /**
     * Validasi otorisasi antar role:
     * - Admin biasa tidak dapat mengedit/menghapus akun admin_root.
     * - Admin root tidak dapat mengubah/setting/menghapus akun admin_root lain, namun dapat mengedit & menghapus seluruh user & admin.
     */
    protected function authorizeUserManagement(?User $actor, User $target, string $actionLabel): void
    {
        if (!$actor) {
            abort(403, 'Akses ditolak.');
        }

        if ($actor->role === 'admin' && $target->role === 'admin_root') {
            abort(403, "Admin tidak memiliki izin untuk {$actionLabel} akun Admin Root.");
        }

        if ($actor->role === 'admin_root' && $target->role === 'admin_root' && $target->id !== $actor->id) {
            abort(403, "Admin Root tidak dapat {$actionLabel} pengaturan akun Admin Root lainnya.");
        }
    }

    /**
     * Dapatkan nama route panel yang sedang aktif ('admin.root.index' atau 'admin.index').
     */
    protected function getPanelRouteName(): string
    {
        return request()->routeIs('admin.root.*') ? 'admin.root.index' : 'admin.index';
    }
}
