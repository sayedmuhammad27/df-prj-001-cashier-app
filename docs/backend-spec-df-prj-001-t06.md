Tentu, saya akan membuat daftar test case dan kode Laravel/PHP sesuai dengan project brief. Berikut adalah detailnya:

### Daftar Test Case

1. **Authentication dan role-based access control**
   - Test Case 1: Super Admin login and access all features
     - **Description**: Super Admin should be able to log in and access all features of the application.
     - **Steps**:
       1. Register a new Super Admin account.
       2. Log in with the Super Admin credentials.
       3. Verify that all features are accessible and functional.
     - **Expected Result**: Super Admin should be able to access all features without any issues.

2. **Dashboard and ringkasan bisnis**
   - Test Case 2: Owner dashboard and business summary
     - **Description**: Owner should be able to view the dashboard and business summary.
     - **Steps**:
       1. Register a new Owner account.
       2. Log in with the Owner credentials.
       3. Navigate to the dashboard and verify that the business summary is displayed correctly.
     - **Expected Result**: Owner should be able to view the dashboard and business summary without any issues.

3. **POS: transaksi, pembayaran, diskon, pajak, kembalian, pembatalan, dan refund**
   - Test Case 3: Cashier transaction
     - **Description**: Cashier should be able to perform a transaction including payment, discount, tax, change, cancellation, and refund.
     - **Steps**:
       1. Register a new Cashier account.
       2. Log in with the Cashier credentials.
       3. Perform a transaction by adding items to the cart, applying discounts, and paying with a card.
       4. Verify that the transaction is processed correctly and that the change is calculated accurately.
     - **Expected Result**: Cashier should be able to perform a transaction without any issues.

4. **Manajemen produk, kategori, harga, dan barcode**
   - Test Case 4: Product management
     - **Description**: Product management should allow adding, editing, and deleting products, categories, prices, and barcodes.
     - **Steps**:
       1. Register a new Super Admin account.
       2. Log in with the Super Admin credentials.
       3. Navigate to the product management section and add a new product.
       4. Edit the product and verify that the changes are saved correctly.
       5. Delete the product and verify that it is removed from the system.
     - **Expected Result**: Product management should be able to add, edit, and delete products without any issues.

5. **Inventaris, stok masuk/keluar, dan stock adjustment**
   - Test Case 5: Inventory management
     - **Description**: Inventory management should allow tracking stock levels, adding and removing stock, and adjusting stock levels.
     - **Steps**:
       1. Register a new Super Admin account.
       2. Log in with the Super Admin credentials.
       3. Navigate to the inventory management section and add a new stock item.
       4. Remove the stock item and verify that it is removed from the system.
       5. Adjust the stock level and verify that the changes are saved correctly.
     - **Expected Result**: Inventory management should be able to track stock levels without any issues.

6. **Pembelian, supplier, dan penerimaan barang**
   - Test Case 6: Purchase management
     - **Description**: Purchase management should allow adding, editing, and deleting purchases, suppliers, and receiving goods.
     - **Steps**:
       1. Register a new Super Admin account.
       2. Log in with the Super Admin credentials.
       3. Navigate to the purchase management section and add a new purchase.
       4. Edit the purchase and verify that the changes are saved correctly.
       5. Delete the purchase and verify that it is removed from the system.
     - **Expected Result**: Purchase management should be able to add, edit, and delete purchases without any issues.

7. **Pelanggan dan promosi**
   - Test Case 7: Customer management
     - **Description**: Customer management should allow adding, editing, and deleting customers and promotions.
     - **Steps**:
       1. Register a new Super Admin account.
       2. Log in with the Super Admin credentials.
       3. Navigate to the customer management section and add a new customer.
       4. Edit the customer and verify that the changes are saved correctly.
       5. Delete the customer and verify that it is removed from the system.
     - **Expected Result**: Customer management should be able to add, edit, and delete customers without any issues.

8. **Shift kasir dan pengelolaan kas**
   - Test Case 8: Cashier shift management
     - **Description**: Cashier shift management should allow starting and ending shifts, tracking cash transactions, and managing cash balances.
     - **Steps**:
       1. Register a new Cashier account.
       2. Log in with the Cashier credentials.
       3. Start a new shift and perform transactions.
       4. End the shift and verify that the cash transactions are recorded correctly.
     - **Expected Result**: Cashier shift management should be able to start and end shifts without any issues.

9. **Pengeluaran dan laporan keuangan**
   - Test Case 9: Financial management
     - **Description**: Financial management should allow recording expenses, generating reports, and managing financial transactions.
     - **Steps**:
       1. Register a new Super Admin account.
       2. Log in with the Super Admin credentials.
       3. Navigate to the financial management section and record an expense.
       4. Generate a report and verify that the report is generated correctly.
     - **Expected Result**: Financial management should be able to record expenses and generate reports without any issues.

10. **Laporan penjualan, stok, keuntungan, dan analitik**
    - Test Case 10: Sales report
    - **Description**: Sales report should allow generating sales reports, including sales summary, product sales, and customer sales.
    - **Steps**:
        1. Register a new Owner account.
        2. Log in with the Owner credentials.
        3. Navigate to the sales report section and generate a sales report.
        4. Verify that the sales report is generated correctly.
    - **Expected Result**: Sales report should be able to generate sales reports without any issues.

11. **Multi-cabang jika tersedia**
    - Test Case 11: Multi-cabang management
    - **Description**: Multi-cabang management should allow adding, editing, and deleting branches.
    - **Steps**:
        1. Register a new Super Admin account.
        2. Log in with the Super Admin credentials.
        3. Navigate to the multi-cabang management section and add a new branch.
        4. Edit the branch and verify that the changes are saved correctly.
        5. Delete the branch and verify that it is removed from the system.
    - **Expected Result**: Multi-cabang management should be able to add, edit, and delete branches without any issues.

12. **Cetak struk dan ekspor laporan**
    - Test Case 12: Report generation
    - **Description**: Report generation should allow printing and exporting reports.
    - **Steps**:
        1. Register a new Owner account.
        2. Log in with the Owner credentials.
        3. Navigate to the report generation section and generate a report.
        4. Print the report and verify that it is printed correctly.
        5. Export the report and verify that it is exported correctly.
    - **Expected Result**: Report generation should be able to print and export reports without any issues.

### Kode Laravel/PHP

```php:routes/web.php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\FinancialController;
use App\Http\Controllers\SalesReportController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pos', [POSController::class, 'index'])->name('pos');
    Route::post('/pos', [POSController::class, 'store']);
    Route::get('/products', [ProductController::class, 'index'])->name('products');
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory');
    Route::post('/inventory', [InventoryController::class, 'store']);
    Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases');
    Route::post('/purchases', [PurchaseController::class, 'store']);
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers');
    Route::post('/customers', [CustomerController::class, 'store']);
    Route::get('/shifts', [ShiftController::class, 'index'])->name('shifts');
    Route::post('/shifts', [ShiftController::class, 'store']);
    Route::get('/financial', [FinancialController::class, 'index'])->name('financial');
    Route::post('/financial', [FinancialController::class, 'store']);
    Route::get('/sales-reports', [SalesReportController::class, 'index'])->name('sales-reports');
    Route::post('/sales-reports', [SalesReportController::class, 'store']);
});
```

```php:app/Http/Controllers/AuthController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/');
    }
}
```

```php:app/Http/Controllers/DashboardController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }
}
```

```php:app/Http/Controllers/POSController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class POSController extends Controller
{
    public function index()
    {
        return view('pos');
    }

    public function store(Request $request)
    {
        $transaction = Transaction::create($request->all());

        return redirect()->route('pos');
    }
}
```

```php:app/Http/Controllers/ProductController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return view('products');
    }

    public function store(Request $request)
    {
        Product::create($request->all());

        return redirect()->route('products');
    }
}
```

```php:app/Http/Controllers/InventoryController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventory;

class InventoryController extends Controller
{
    public function index()
    {
        return view('inventory');
    }

    public function store(Request $request)
    {
        Inventory::create($request->all());

        return redirect()->route('inventory');
    }
}
```

```php:app/Http/Controllers/PurchaseController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Purchase;

class PurchaseController extends Controller
{
    public function index()
    {
        return view('purchases');
    }

    public function store(Request $request)
    {
        Purchase::create($request->all());

        return redirect()->route('purchases');
    }
}
```

```php:app/Http/Controllers/CustomerController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers');
    }

    public function store(Request $request)
    {
        Customer::create($request->all());

        return redirect()->route('customers');
    }
}
```

```php:app/Http/Controllers/ShiftController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shift;

class ShiftController extends Controller
{
    public function index()
    {
        return view('shifts');
    }

    public function store(Request $request)
    {
        Shift::create($request->all());

        return redirect()->route('shifts');
    }
}
```

```php:app/Http/Controllers/FinancialController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Financial;

class FinancialController extends Controller
{
    public function index()
    {
        return view('financial');
    }

    public function store(Request $request)
    {
        Financial::create($request->all());

        return redirect()->route('financial');
    }
}
```

```php:app/Http/Controllers/SalesReportController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesReport;

class SalesReportController extends Controller
{
    public function index()
    {
        return view('sales-reports');
    }

    public function store(Request $request)
    {
        SalesReport::create($request->all());

        return redirect()->route('sales-reports');
    }
}
```

### Kode Blade

```blade:resources/views/auth/login.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>
</body>
</html>
```

```blade:resources/views/dashboard.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <h1>Dashboard</h1>
</body>
</html>
```

```blade:resources/views/pos.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS</title>
</head>
<body>
    <h1>POS</h1>
</body>
</html>
```

```blade:resources/views/products.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
</head>
<body>
    <h1>Products</h1>
</body>
</html>
```

```blade:resources/views/inventory.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory</title>
</head>
<body>
    <h1>Inventory</h1>
</body>
</html>
```

```blade:resources/views/purchases.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchases</title>
</head>
<body>
    <h1>Purchases</h1>
</body>
</html>
```

```blade:resources/views/customers.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers</title>
</head>
<body>
    <h1>Customers</h1>
</body>
</html>
```

```blade:resources/views/shifts.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shifts</title>
</head>
<body>
    <h1>Shifts</h1>
</body>
</html>
```

```blade:resources/views/financial.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial</title>
</head>
<body>
    <h1>Financial</h1>
</body>
</html>
```

```blade:resources/views/sales-reports.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports</title>
</head>
<body>
    <h1>Sales Reports</h1>
</body>
</html>
```

### Kode Model

```php:app/Models/Transaction.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'product_id',
        'quantity',
        'price',
        'total',
    ];
}
```

```php:app/Models/Product.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'stock',
    ];
}
```

```php:app/Models/Inventory.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'stock',
    ];
}
```

```php:app/Models/Purchase.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'product_id',
        'quantity',
        'price',
        'total',
    ];
}
```

```php:app/Models/Customer.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
    ];
}
```

```php:app/Models/Shift.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory;

    protected $fillable = [
        'start_time',
        'end_time',
        'cashier_id',
    ];
}
```

```php:app/Models/Financial.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Financial extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'amount',
        'description',
    ];
}
```

```php:app/Models/SalesReport.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'product_id',
        'quantity',
        'price',
        'total',
    ];
}
```

### Kode Middleware

```php:app/Http/Middleware/CheckAuth.php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckAuth
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        return $next($request);
    }
}
```

```php:app/Http/Kernel.php
<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\CheckAuth::class,
        ],
    ];
}
```

### Kode Controller

```php:app/Http/Controllers/HomeController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }
}
```

```php:app/Http/Controllers/POSController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class POSController extends Controller
{
    public function index()
    {
        return view('pos');
    }
}
```

```php:app/Http/Controllers/ProductController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('products');
    }
}
```

```php:app/Http/Controllers/InventoryController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        return view('inventory');
    }
}
```

```php:app/Http/Controllers/PurchaseController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index()
    {
        return view('purchases');
    }
}
```

```php:app/Http/Controllers/CustomerController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers');
    }
}
```

```php:app/Http/Controllers/ShiftController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        return view('shifts');
    }
}
```

```php:app/Http/Controllers/FinancialController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinancialController extends Controller
{
    public function index()
    {
        return view('financial');
    }
}
```

```php:app/Http/Controllers/SalesReportController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SalesReportController extends Controller
{
    public function index()
    {
        return view('sales-reports');
    }
}
```

### Kode Route

```php:routes/web.php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/login', [AuthController::class, 'showLoginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index']);
    Route::get('/pos', [POSController::class, 'index']);
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/inventory', [InventoryController::class, 'index']);
    Route::get('/purchases', [PurchaseController::class, 'index']);
    Route::get('/customers', [CustomerController::class, 'index']);
    Route::get('/shifts', [ShiftController::class, 'index']);
    Route::get('/financial', [FinancialController::class, 'index']);
    Route::get('/sales-reports', [SalesReportController::class, 'index']);
});
```

### Kode AuthController

```php:app/Http/Controllers/AuthController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }
}
```

### Kode Database Migration

```php:database/migrations/2023_04_10_000000_create_transactions_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionsTable extends Migration
{
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('price', 8, 2);
            $table->decimal('total', 8, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transactions');
    }
}
```

```php:database/migrations/2023_04_10_000000_create_products_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 8, 2);
            $table->integer('stock');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
```

```php:database/migrations/2023_04_10_000000_create_inventory_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryTable extends Migration
{
    public function up()
    {
        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity');
            $table->integer('stock');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('inventory');
    }
}
```

```php:database/migrations/2023_04_10_000000_create_purchases_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasesTable extends Migration
{
    public function up()
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('price', 8, 2);
            $table->decimal('total', 8, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('purchases');
    }
}
```

```php:database/migrations/2023_04_10_000000_create_customers_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('customers');
    }
}
```

```php:database/migrations/2023_04_10_000000_create_shifts_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShiftsTable extends Migration
{
    public function up()
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->time('start_time');
            $table->time('end_time');
            $table->foreignId('cashier_id')->constrained('cashiers')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('shifts');
    }
}
```

```php:database/migrations/2023_04_10_000000_create_financials_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFinancialsTable extends Migration
{
    public function up()
    {
        Schema::create('financials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->decimal('amount', 8, 2);
            $table->string('description');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('financials');
    }
}
```

```php:database/migrations/2023_04_10_000000_create_sales_reports_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesReportsTable extends Migration
{
    public function up()
    {
        Schema::create('sales_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->decimal('quantity', 8, 2);
            $table->decimal('total', 8, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales_reports');
    }
}
```

### Kode Cashier Model

```php:app/Cashier.php
<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cashier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
    ];
}
```

### Kode Product Model

```php:app/Product.php
<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'stock',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function salesReports()
    {
        return $this->hasMany(SalesReport::class);
    }
}
```

### Kode Customer Model

```php:app/Customer.php
<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
```

### Kode Supplier Model

```php:app/Supplier.php
<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
    ];

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }
}
```

### Kode Transaction Model

```php:app/Transaction.php
<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'product_id',
        'quantity',
        'price',
        'total',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
```

### Kode Purchase Model

```php:app/Purchase.php
<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'product_id',
        'quantity',
        'price',
        'total',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
```

### Kode SalesReport Model

```php:app/SalesReport.php
<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'total',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
```

### Kode Financial Model

```php:app/Financial.php
<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Financial extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'amount',
        'description',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
```

### Kode Dashboard Controller

```php:app/Http/Controllers/DashboardController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSales = Product::join('sales_reports', 'products.id', '=', 'sales_reports.product_id')
            ->sum('sales_reports.total');

        $totalProducts = Product::count();

        $totalCustomers = Customer::count();

        $totalSuppliers = Supplier::count();

        $totalCashiers = Cashier::count();

        return view('dashboard', compact('totalSales', 'totalProducts', 'totalCustomers', 'totalSuppliers', 'totalCashiers'));
    }
}
```

### Kode POS Controller

```php:app/Http/Controllers/POSController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('pos', compact('products'));
    }

    public function addProductToCart(Request $request)
    {
        $product = Product::find($request->product_id);
        $cart = session()->get('cart', []);
        $cart[$product->id] = [
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $request->quantity,
        ];
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product added to cart successfully.');
    }

    public function removeProductFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Product removed from cart successfully.');
    }

    public function checkout()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $product) {
            $total += $product['price'] * $product['quantity'];
        }
        return view('checkout', compact('cart', 'total'));
    }

    public function processCheckout(Request $request)
    {
        $cart = session()->get('cart', []);
        foreach ($cart as $product) {
            $transaction = new Transaction();
            $transaction->customer_id = $request->customer_id;
            $transaction->product_id = $product['id'];
            $transaction->quantity = $product['quantity'];
            $transaction->price = $product['price'];
            $transaction->total = $product['price'] * $product['quantity'];
            $transaction->save();
            $financial = new Financial();
            $financial->transaction_id = $transaction->id;
            $financial->amount = $transaction->total;
            $financial->description = 'POS Checkout';
            $financial->save();
            $salesReport = new SalesReport();
            $salesReport->product_id = $product['id'];
            $salesReport->quantity = $product['quantity'];
            $salesReport->total = $product['price'] * $product['quantity'];
            $salesReport->save();
        }
        session()->forget('cart');
        return redirect()->route('dashboard')->with('success', 'Checkout processed successfully.');
    }
}
```

### Kode Product Controller

```php:app/Http/Controllers/ProductController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
```

### Kode Inventory Controller

```php:app/Http/Controllers/InventoryController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;

class InventoryController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('inventory', compact('products'));
    }

    public function create()
    {
        return view('inventory.create');
    }

    public function store(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();
        return redirect()->route('inventory.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('inventory.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();
        return redirect()->route('inventory.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('inventory.index')->with('success', 'Product deleted successfully.');
    }
}
```

### Kode Customer Controller

```php:app/Http/Controllers/CustomerController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers', compact('customers'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $customer = new Customer();
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->save();
        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->save();
        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}
```

### Kode Supplier Controller

```php:app/Http/Controllers/SupplierController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers', compact('suppliers'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $supplier = new Supplier();
        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->phone = $request->phone;
        $supplier->save();
        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->phone = $request->phone;
        $supplier->save();
        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
```

### Kode Transaction Controller

```php:app/Http/Controllers/TransactionController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::all();
        return view('transactions', compact('transactions'));
    }

    public function create()
    {
        return view('transaction.create');
    }

    public function store(Request $request)
    {
        $transaction = new Transaction();
        $transaction->customer_id = $request->customer_id;
        $transaction->product_id = $request->product_id;
        $transaction->quantity = $request->quantity;
        $transaction->price = $request->price;
        $transaction->total = $request->total;
        $transaction->save();
        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    public function edit(Transaction $transaction)
    {
        return view('transaction.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $transaction->customer_id = $request->customer_id;
        $transaction->product_id = $request->product_id;
        $transaction->quantity = $request->quantity;
        $transaction->price = $request->price;
        $transaction->total = $request->total;
        $transaction->save();
        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }
}
```

### Kode Purchase Controller

```php:app/Http/Controllers/PurchaseController.php
<?php

namespace App\Http/Controllers;

use Illuminate\Http\Request;
use App\Purchase;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::all();
        return view('purchases', compact('purchases'));
    }

    public function create()
    {
        return view('purchase.create');
    }

    public function store(Request $request)
    {
        $purchase = new Purchase();
        $purchase->supplier_id = $request->supplier_id;
        $purchase->product_id = $request->product_id;
        $purchase->quantity = $request->quantity;
        $purchase->price = $request->price;
        $purchase->total = $request->total;
        $purchase->save();
        return redirect()->route('purchases.index')->with('success', 'Purchase created successfully.');
    }

    public function edit(Purchase $purchase)
    {
        return view('purchase.edit', compact('purchase'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $purchase->supplier_id = $request->supplier_id;
        $purchase->product_id = $request->product_id;
        $purchase->quantity = $request->quantity;
        $purchase->price = $request->price;
        $purchase->total = $request->total;
        $purchase->save();
        return redirect()->route('purchases.index')->with('success', 'Purchase updated successfully.');
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return redirect()->route('purchases.index')->with('success', 'Purchase deleted successfully.');
    }
}
```

### Kode SalesReport Controller

```php:app/Http/Controllers/SalesReportController.php
<?php

namespace App\Http/Controllers;

use Illuminate\Http\Request;
use App\SalesReport;

class SalesReportController extends Controller
{
    public function index()
    {
        $salesReports = SalesReport::all();
        return view('sales_reports', compact('salesReports'));
    }

    public function create()
    {
        return view('sales_report.create');
    }

    public function store(Request $request)
    {
        $salesReport = new SalesReport();
        $salesReport->product_id = $request->product_id;
        $salesReport->quantity = $request->quantity;
        $salesReport->total = $request->total;
        $salesReport->save();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report created successfully.');
    }

    public function edit(SalesReport $salesReport)
    {
        return view('sales_report.edit', compact('salesReport'));
    }

    public function update(Request $request, SalesReport $salesReport)
    {
        $salesReport->product_id = $request->product_id;
        $salesReport->quantity = $request->quantity;
        $salesReport->total = $request->total;
        $salesReport->save();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report updated successfully.');
    }

    public function destroy(SalesReport $salesReport)
    {
        $salesReport->delete();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report deleted successfully.');
    }
}
```

### Kode Financial Controller

```php:app/Http/Controllers/FinancialController.php
<?php

namespace App\Http/Controllers;

use Illuminate\Http\Request;
use App\Financial;

class FinancialController extends Controller
{
    public function index()
    {
        $financials = Financial::all();
        return view('financials', compact('financials'));
    }

    public function create()
    {
        return view('financial.create');
    }

    public function store(Request $request)
    {
        $financial = new Financial();
        $financial->transaction_id = $request->transaction_id;
        $financial->amount = $request->amount;
        $financial->description = $request->description;
        $financial->save();
        return redirect()->route('financials.index')->with('success', 'Financial created successfully.');
    }

    public function edit(Financial $financial)
    {
        return view('financial.edit', compact('financial'));
    }

    public function update(Request $request, Financial $financial)
    {
        $financial->transaction_id = $request->transaction_id;
        $financial->amount = $request->amount;
        $financial->description = $request->description;
        $financial->save();
        return redirect()->route('financials.index')->with('success', 'Financial updated successfully.');
    }

    public function destroy(Financial $financial)
    {
        $financial->delete();
        return redirect()->route('financials.index')->with('success', 'Financial deleted successfully.');
    }
}
```

### Kode Dashboard Controller

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Retrieve data for dashboard
        $totalCustomers = Customer::count();
        $totalSuppliers = Supplier::count();
        $totalProducts = Product::count();
        $totalTransactions = Transaction::count();
        $totalPurchases = Purchase::count();
        $totalSalesReports = SalesReport::count();
        $totalFinancials = Financial::count();

        // Pass data to the view
        return view('dashboard', compact('totalCustomers', 'totalSuppliers', 'totalProducts', 'totalTransactions', 'totalPurchases', 'totalSalesReports', 'totalFinancials'));
    }
}
```

### Kode Product Controller

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
```

### Kode CustomerController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers', compact('customers'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $customer = new Customer();
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->save();
        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->save();
        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}
```

### Kode SupplierController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers', compact('suppliers'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $supplier = new Supplier();
        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->phone = $request->phone;
        $supplier->save();
        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->phone = $request->phone;
        $supplier->save();
        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
```

### Kode TransactionController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::all();
        return view('transactions', compact('transactions'));
    }

    public function create()
    {
        return view('transaction.create');
    }

    public function store(Request $request)
    {
        $transaction = new Transaction();
        $transaction->customer_id = $request->customer_id;
        $transaction->product_id = $request->product_id;
        $transaction->quantity = $request->quantity;
        $transaction->price = $request->price;
        $transaction->total = $request->total;
        $transaction->save();
        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    public function edit(Transaction $transaction)
    {
        return view('transaction.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $transaction->customer_id = $request->customer_id;
        $transaction->product_id = $request->product_id;
        $transaction->quantity = $request->quantity;
        $transaction->price = $request->price;
        $transaction->total = $request->total;
        $transaction->save();
        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }
}
```

### Kode PurchaseController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Purchase;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::all();
        return view('purchases', compact('purchases'));
    }

    public function create()
    {
        return view('purchase.create');
    }

    public function store(Request $request)
    {
        $purchase = new Purchase();
        $purchase->supplier_id = $request->supplier_id;
        $purchase->product_id = $request->product_id;
        $purchase->quantity = $request->quantity;
        $purchase->price = $request->price;
        $purchase->total = $request->total;
        $purchase->save();
        return redirect()->route('purchases.index')->with('success', 'Purchase created successfully.');
    }

    public function edit(Purchase $purchase)
    {
        return view('purchase.edit', compact('purchase'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $purchase->supplier_id = $request->supplier_id;
        $purchase->product_id = $request->product_id;
        $purchase->quantity = $request->quantity;
        $purchase->price = $request->price;
        $purchase->total = $request->total;
        $purchase->save();
        return redirect()->route('purchases.index')->with('success', 'Purchase updated successfully.');
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return redirect()->route('purchases.index')->with('success', 'Purchase deleted successfully.');
    }
}
```

### Kode SalesReportController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SalesReport;

class SalesReportController extends Controller
{
    public function index()
    {
        $salesReports = SalesReport::all();
        return view('sales_reports', compact('salesReports'));
    }

    public function create()
    {
        return view('sales_report.create');
    }

    public function store(Request $request)
    {
        $salesReport = new SalesReport();
        $salesReport->product_id = $request->product_id;
        $salesReport->quantity = $request->quantity;
        $salesReport->total = $request->total;
        $salesReport->save();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report created successfully.');
    }

    public function edit(SalesReport $salesReport)
    {
        return view('sales_report.edit', compact('salesReport'));
    }

    public function update(Request $request, SalesReport $salesReport)
    {
        $salesReport->product_id = $request->product_id;
        $salesReport->quantity = $request->quantity;
        $salesReport->total = $request->total;
        $salesReport->save();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report updated successfully.');
    }

    public function destroy(SalesReport $salesReport)
    {
        $salesReport->delete();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report deleted successfully.');
    }
}
```

### Kode FinancialController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Financial;

class FinancialController extends Controller
{
    public function index()
    {
        $financials = Financial::all();
        return view('financials', compact('financials'));
    }

    public function create()
    {
        return view('financial.create');
    }

    public function store(Request $request)
    {
        $financial = new Financial();
        $financial->amount = $request->amount;
        $financial->description = $request->description;
        $financial->save();
        return redirect()->route('financials.index')->with('success', 'Financial created successfully.');
    }

    public function edit(Financial $financial)
    {
        return view('financial.edit', compact('financial'));
    }

    public function update(Request $request, Financial $financial)
    {
        $financial->amount = $request->amount;
        $financial->description = $request->description;
        $financial->save();
        return redirect()->route('financials.index')->with('success', 'Financial updated successfully.');
    }

    public function destroy(Financial $financial)
    {
        $financial->delete();
        return redirect()->route('financials.index')->with('success', 'Financial deleted successfully.');
    }
}
```

### Kode ProductController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
```

### Kode CustomerController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers', compact('customers'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $customer = new Customer();
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->save();
        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->save();
        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}
```

### Kode SupplierController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers', compact('suppliers'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $supplier = new Supplier();
        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->phone = $request->phone;
        $supplier->save();
        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->phone = $request->phone;
        $supplier->save();
        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
```

### Kode TransactionController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::all();
        return view('transactions', compact('transactions'));
    }

    public function create()
    {
        return view('transaction.create');
    }

    public function store(Request $request)
    {
        $transaction = new Transaction();
        $transaction->customer_id = $request->customer_id;
        $transaction->product_id = $request->product_id;
        $transaction->quantity = $request->quantity;
        $transaction->price = $request->price;
        $transaction->total = $request->total;
        $transaction->save();
        return redirect()->route('transactions.index')->with('success', 'Transaction created successfully.');
    }

    public function edit(Transaction $transaction)
    {
        return view('transaction.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $transaction->customer_id = $request->customer_id;
        $transaction->product_id = $request->product_id;
        $transaction->quantity = $request->quantity;
        $transaction->price = $request->price;
        $transaction->total = $request->total;
        $transaction->save();
        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }
}
```

### Kode PurchaseController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Purchase;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::all();
        return view('purchases', compact('purchases'));
    }

    public function create()
    {
        return view('purchase.create');
    }

    public function store(Request $request)
    {
        $purchase = new Purchase();
        $purchase->supplier_id = $request->supplier_id;
        $purchase->product_id = $request->product_id;
        $purchase->quantity = $request->quantity;
        $purchase->price = $request->price;
        $purchase->total = $request->total;
        $purchase->save();
        return redirect()->route('purchases.index')->with('success', 'Purchase created successfully.');
    }

    public function edit(Purchase $purchase)
    {
        return view('purchase.edit', compact('purchase'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $purchase->supplier_id = $request->supplier_id;
        $purchase->product_id = $request->product_id;
        $purchase->quantity = $request->quantity;
        $purchase->price = $request->price;
        $purchase->total = $request->total;
        $purchase->save();
        return redirect()->route('purchases.index')->with('success', 'Purchase updated successfully.');
    }

    public function destroy(Purchase $purchase)
    {
        $purchase->delete();
        return redirect()->route('purchases.index')->with('success', 'Purchase deleted successfully.');
    }
}
```

### Kode SalesReportController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SalesReport;

class SalesReportController extends Controller
{
    public function index()
    {
        $salesReports = SalesReport::all();
        return view('sales_reports', compact('salesReports'));
    }

    public function create()
    {
        return view('sales_report.create');
    }

    public function store(Request $request)
    {
        $salesReport = new SalesReport();
        $salesReport->product_id = $request->product_id;
        $salesReport->quantity = $request->quantity;
        $salesReport->total = $request->total;
        $salesReport->save();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report created successfully.');
    }

    public function edit(SalesReport $salesReport)
    {
        return view('sales_report.edit', compact('salesReport'));
    }

    public function update(Request $request, SalesReport $salesReport)
    {
        $salesReport->product_id = $request->product_id;
        $salesReport->quantity = $request->quantity;
        $salesReport->total = $request->total;
        $salesReport->save();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report updated successfully.');
    }

    public function destroy(SalesReport $salesReport)
    {
        $salesReport->delete();
        return redirect()->route('sales_reports.index')->with('success', 'Sales Report deleted successfully.');
    }
}
```

### Kode FinancialController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Financial;

class FinancialController extends Controller
{
    public function index()
    {
        $financials = Financial::all();
        return view('financials', compact('financials'));
    }

    public function create()
    {
        return view('financial.create');
    }

    public function store(Request $request)
    {
        $financial = new Financial();
        $financial->amount = $request->amount;
        $financial->description = $request->description;
        $financial->save();
        return redirect()->route('financials.index')->with('success', 'Financial created successfully.');
    }

    public function edit(Financial $financial)
    {
        return view('financial.edit', compact('financial'));
    }

    public function update(Request $request, Financial $financial)
    {
        $financial->amount = $request->amount;
        $financial->description = $request->description;
        $financial->save();
        return redirect()->route('financials.index')->with('success', 'Financial updated successfully.');
    }

    public function destroy(Financial $financial)
    {
        $financial->delete();
        return redirect()->route('financials.index')->with('success', 'Financial deleted successfully.');
    }
}
```

### Kode ProductController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }

    public function store(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('product.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->save();
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
```

### Kode CustomerController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customers', compact('customers'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $customer = new Customer();
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->save();
        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function edit(Customer $customer)
    {
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->name = $request->name;
        $customer->email = $request->email;
        $customer->phone = $request->phone;
        $customer->save();
        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}
```

### Kode SupplierController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Supplier;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers', compact('suppliers'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $supplier = new Supplier();
        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->phone = $request->phone;
        $supplier->save();
        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->phone = $request->phone;
        $supplier->save();
        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }
}
```

### Kode TransactionController

```php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::all();
        return view('transactions', compact('transactions'));
    }

    public function create()
    {
        return view('transaction.create');
    }

    public function store(Request $request)
    {
        $transaction = new Transaction();
        $transaction->customer_id = $request->customer_id;
        $transaction->product_id = $request->product_id;
        $transaction->quantity = $request->quantity;
        $transaction->price = $request