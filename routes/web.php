<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Admin\AdminBookController;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminBorrowReturnController;
use App\Http\Controllers\Admin\AdminBorrowRequestController;
use App\Http\Controllers\Admin\AdminFeedbackController;
use App\Http\Controllers\Admin\AdminAuthorController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminSlideController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CountViewConller;
use App\Http\Controllers\CartController;
use App\Http\Controllers\BorrowRequestController;
use App\Http\Controllers\BorrowReturnController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;

//user
Route::get('blog', [UserController::class, 'blog'])->name('blog');
Route::get('edit-user/{id}', [UserController::class, 'edit'])->name('edit-user');
Route::put('update-user/{id}', [UserController::class, 'update'])->name('update-user');

//borrow_return
Route::post('send-request/{user_id}',  [BorrowRequestController::class, 'sendRequest'])->name('send-request');
Route::get('approved/{id}',  [BorrowRequestController::class, 'approved'])->name('approved');
Route::get('pending/{id}',  [BorrowRequestController::class, 'pending'])->name('pending');
Route::get('rejected/{id}',  [BorrowRequestController::class, 'rejected'])->name('rejected');

Route::get('borrowing/{id}',  [BorrowReturnController::class, 'borrowing'])->name('borrowing');

//borrow_request
Route::get('detail-request/{id}',  [BorrowRequestController::class, 'detailRequest'])->name('detail-request');

//count_view
Route::post('count-view/{id}', [CountViewConller::class, 'store']);

//Cart
Route::post('reduce/{cart}', [CartController::class, 'reduce'])->name('reduce.cart');
Route::post('increase/{cart}', [CartController::class, 'increase'])->name('increase.cart');
Route::delete('delete/{cart}', [CartController::class, 'destroy']);
Route::get('cart/{id}', [CartController::class, 'index'])->name('cart');
Route::post('create-cart/{book}/{quantity}/{user}', [CartController::class, 'store'])->name('create-cart');


//search 
Route::post('search-book', [SearchController::class, 'searchBook'])->name('search-book');
Route::get('search', [SearchController::class, 'create'])->name('form-search-book');
Route::get('search-category/{search}/{category}', [SearchController::class, 'searchCategory'])->name('search-book-category');

//category book
Route::get('category-book/{category}', [SearchController::class, 'bookOfCategory'])->name('book.category');

///favorite
Route::get('list-favorite/{id}', [FavoriteController::class, 'index'])->name('list-favorite');
Route::post('favorite/{book_id}/{user_id}', [FavoriteController::class, 'store'])->name('favorite');
Route::delete('delete-favorite-book/{id}', [FavoriteController::class, 'delete'])->name('delete-favorite-book');

//bookclient
Route::get('book/detail/{id}', [BookController::class, 'show'])->name('book-detail');
Route::get('shop', [BookController::class, 'index'])->name('shop');
Route::get('shop-book-category/{category}', [BookController::class, 'indexBookCategory'])->name('shop-book-category');

//feedback
Route::prefix('feedback')->group(function () {
    Route::get('comment/{book_id}/{user_id}', [FeedbackController::class, 'create'])->name('comment');
    Route::post('rating/{book_id}/{user_id}/{comment}', [FeedbackController::class, 'store'])->name('rating');
});

//checkout
Route::post('checkout', [OrderController::class, 'show'])->name('checkout');
Route::post('checkout-store', [OrderController::class, 'store'])->name('checkout.store');

//order
Route::get('result-order', [OrderController::class, 'showResultOrder'])->name('result.order');
Route::get('history-order/{user_id}', [OrderController::class, 'historyOrder'])->name('history.order');
Route::put('update-order/{user_id}', [OrderController::class, 'update'])->name('update.order');
Route::get('update-order/{user_id}', [OrderController::class, 'edit'])->name('update.order');
Route::get('detail-order/{user_id}', [OrderController::class, 'showDetail'])->name('order.detail');

//contact   
Route::post('contact-store', [ContactController::class, 'store'])->name('contact.store');

//login
Route::get('/logout', [UserController::class, 'Logout'])->name('logout');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('show-form-create', [UserController::class, 'showFormCreate'])->name('show-form-create');
Route::post('store-user', [UserController::class, 'store'])->name('store-user');
Route::get('show-login', [UserController::class, 'showLogin'])->name('show-login');
Route::post('login', [UserController::class, 'login'])->name('login');

Route::group(['middleware' => 'IsAdmin', 'prefix' => 'admin'], function () {
    Route::get('/home', [AdminHomeController::class, 'index'])->name('home-admin');
    Route::prefix('book')->group(function () {
        Route::get('show-create-book', [AdminBookController::class, 'showCreateBook'])->name('create-book');
        Route::post('store-book', [AdminBookController::class, 'store'])->name('store-book');
        Route::get('manager-book', [AdminBookController::class, 'managerBook'])->name('manager-book');
        Route::get('edit-book/{id}', [AdminBookController::class, 'edit'])->name('edit-book');
        Route::put('update/{id}', [AdminBookController::class, 'update'])->name('update-book');
        Route::delete('delete/{id}', [AdminBookController::class, 'delete'])->name('delete-book');

        //category
        Route::get('category', [AdminCategoryController::class, 'create'])->name('category');
        Route::get('list-category', [AdminCategoryController::class, 'index'])->name('list.category');
        Route::get('edit-category/{id}', [AdminCategoryController::class, 'edit'])->name('edit.category');
        Route::post('category', [AdminCategoryController::class, 'store'])->name('category');
        Route::put('update-category/{id}', [AdminCategoryController::class, 'update'])->name('update.category');
        Route::delete('delete-category/{id}', [AdminCategoryController::class, 'destroy'])->name('delete.category');

        //order
        Route::get('manager-order', [AdminOrderController::class, 'index'])->name('manager.order');
        Route::put('update-order/{id}', [AdminOrderController::class, 'update'])->name('admin.update.order');
        
        //contact 
        Route::get('list-contact', [AdminContactController::class, 'index'])->name('list.contacts');
        Route::put('update-contact/{id}', [AdminContactController::class, 'update'])->name('update.contacts');

        //comment_of_book
        Route::get('list-comment-book/{id}', [AdminFeedbackController::class, 'feedback'])->name('list-feedback');
        Route::delete('delete-comment/{id}', [AdminFeedbackController::class, 'remove']);

        //author
        Route::get('quantity-book-belong-to-author', [AdminAuthorController::class, 'AuthorStatisticsByBook'])->name('author-statistics-by-book');
    });
    Route::prefix('user')->group(function () {
        Route::get('manager-user', [AdminUserController::class, 'manager'])->name('manager-user');
        Route::delete('delete/{id}', [AdminUserController::class, 'delete'])->name('delete-user');
        
    });
    Route::prefix('slide')->group(function () {
        Route::get('slide', [AdminSlideController::class, 'create'])->name('slide');
        Route::post('slide', [AdminSlideController::class, 'store'])->name('slide');
        Route::get('slide/{id}', [AdminSlideController::class, 'edit'])->name('slide.edit');
        Route::put('slide/{id}', [AdminSlideController::class, 'update'])->name('update.slide');
        Route::get('list-slide', [AdminSlideController::class, 'index'])->name('list.slide');
        Route::delete('delete/{id}', [AdminSlideController::class, 'destroy'])->name('delete-slide');
        
    });
    Route::prefix('borrow-return')->group(function () {
        //request borrow
        Route::get('list-request-borrow-return', [AdminBorrowRequestController::class, 'index'])->name('list-request-borrow-return');
        Route::get('/requests', [AdminBorrowRequestController::class, 'index'])->name('admin.requests.index');
        Route::post('/requests/approve/{id}', [AdminBorrowRequestController::class, 'approve']);
        Route::delete('/requests/reject/{id}', [AdminBorrowRequestController::class, 'reject']);

        //request borrow detail
        Route::get('/request/detail/{id}', [AdminBorrowRequestController::class, 'showRequestDetail'])->name('admin.requests.detail');
        Route::delete('/request/detail/reject/{id}', [AdminBorrowRequestController::class, 'borrowRequestDetailReject']);

        //borrow_return
        Route::get('list-pending-return', [AdminBorrowReturnController::class, 'ListPendingReturn'])->name('list-pending-return');
        Route::patch('complete-return/{id}', [AdminBorrowReturnController::class, 'completeReturn']);
        Route::get('overdue-list', [AdminBorrowReturnController::class, 'overdueList'])->name('list-overdue');
        Route::get('reminder-overdue/{id}', [AdminBorrowReturnController::class, 'reminderOverdue']);
        Route::get('list-complete', [AdminBorrowReturnController::class, 'completes'])->name('list-complete');

    });
});
Route::get('/no-access', [AdminHomeController::class, 'noAccess'])->name('no-access');




















































































































