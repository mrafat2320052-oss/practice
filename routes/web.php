<?php

use App\Features\Auth\LogoutController;
use App\Features\BidAcceptance\BidAcceptanceController;
use App\Features\BiddingPosts\BiddingPostController;
use App\Features\Booking\BookingController;
use App\Features\Catalog\CatalogController;
use App\Features\Dashboard\DashboardController;
use App\Features\Login\LoginController;
use App\Features\Messaging\ConversationController;
use App\Features\Messaging\MessageController;
use App\Features\Notifications\NotificationController;
use App\Features\Profile\ProfileController;
use App\Features\Provider\BidHistoryController;
use App\Features\Provider\ProviderDashboardController;
use App\Features\Provider\ProviderProfileController;
use App\Features\Provider\TaskDiscoveryController;
use App\Features\ProviderBidding\ProviderBidController;
use App\Features\Registration\RegistrationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [RegistrationController::class, 'index'])->name('register');
    Route::post('/register', [RegistrationController::class, 'register'])
        ->middleware('throttle:10,1')->name('register.store');
});
Route::get('/register.php', fn () => redirect()->route('register', [], 301));
Route::post('/logout', LogoutController::class)->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::get('/messages', [ConversationController::class, 'index'])->name('messages.index');
    Route::get('/messages/assignments/{assignment}', [ConversationController::class, 'show'])->whereNumber('assignment')->name('messages.show');
    Route::post('/messages/conversations/{conversation}', [MessageController::class, 'store'])->whereNumber('conversation')->name('messages.store');
});

// Public catalog and profile images.
Route::get('/services', [CatalogController::class, 'index'])->name('services.index');
Route::get('/services/details', [CatalogController::class, 'show'])->name('services.show');
Route::get('/profile-photos/{filename}', [ProfileController::class, 'photo'])->name('profile.photo');
Route::get('/customer/service-details.php', fn (Request $request) => redirect()->route('services.show', $request->query(), 301));
Route::get('/customer/profile.php', fn () => redirect()->route('profile.edit', [], 301));

// Customer workspace and owner-scoped task selection.
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/bidding-posts/{post}/bids', [BidAcceptanceController::class, 'index'])->whereNumber('post')->name('customer.bids.index');
    Route::get('/customer/bidding-posts/{post}/bids/{bid}/confirm', [BidAcceptanceController::class, 'confirm'])->whereNumber(['post', 'bid'])->name('customer.bids.confirm');
    Route::post('/customer/bidding-posts/{post}/bids/{bid}/accept', [BidAcceptanceController::class, 'accept'])->whereNumber(['post', 'bid'])->name('customer.bids.accept');
    Route::get('/customer/bidding-posts/{post}/selection', [BidAcceptanceController::class, 'show'])->whereNumber('post')->name('customer.bids.selection');
    Route::get('/customer/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/customer/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/customer/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/customer/bidding-posts', [BiddingPostController::class, 'index'])->name('bidding-posts.index');
    Route::post('/customer/bidding-posts', [BiddingPostController::class, 'store'])->name('bidding-posts.store');
    Route::get('/customer/bidding-posts/{post}', [BiddingPostController::class, 'show'])->whereNumber('post')->name('bidding-posts.show');
    Route::get('/customer/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::get('/customer/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/customer/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/customer/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
});
Route::middleware(['auth', 'role:provider'])->group(function () {
    Route::get('/provider/dashboard', ProviderDashboardController::class)->name('provider.dashboard');
    Route::get('/provider/profile', [ProviderProfileController::class, 'edit'])->name('provider.profile.edit');
    Route::put('/provider/profile', [ProviderProfileController::class, 'update'])->name('provider.profile.update');
    Route::get('/provider/tasks', [TaskDiscoveryController::class, 'index'])->name('provider.tasks.index');
    Route::get('/provider/tasks/{post}', [TaskDiscoveryController::class, 'show'])->whereNumber('post')->name('provider.tasks.show');
    Route::get('/provider/bids', BidHistoryController::class)->name('provider.bids.index');
    Route::get('/provider/tasks/{post}/bid', [ProviderBidController::class, 'create'])->whereNumber('post')->name('provider.bids.create');
    Route::post('/provider/tasks/{post}/bids', [ProviderBidController::class, 'store'])->whereNumber('post')->name('provider.bids.store');
    Route::get('/provider/bids/{bid}', [ProviderBidController::class, 'show'])->whereNumber('bid')->name('provider.bids.show');
    Route::patch('/provider/bids/{bid}/withdraw', [ProviderBidController::class, 'withdraw'])->whereNumber('bid')->name('provider.bids.withdraw');
});
Route::view('/admin/dashboard', 'features.login.account', ['pageTitle' => 'Admin dashboard'])
    ->middleware(['auth', 'role:admin'])->name('admin.dashboard');
