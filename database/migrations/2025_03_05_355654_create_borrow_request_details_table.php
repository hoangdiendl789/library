<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBorrowRequestDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('borrow_request_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('borrow_requests_id');
            $table->unsignedBigInteger('book_id');
            $table->integer('quantity');
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('book_id')->references('id')->on('book')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('borrow_requests_id')->references('id')->on('borrow_requests')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('borrow_request_details');
    }
}
