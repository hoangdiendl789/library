<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('book', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('price');
            $table->string('author');
            $table->string('quantity');   
            $table->string('image');   
            $table->string('decription');   
            $table->string('ngay_xuat_ban');   
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('factory_id');
            $table->timestamps();
            $table->softDeletes();
            $table->string('status');
            $table->foreign('category_id')
                    ->references('id')
                    ->on('categories')
                    ->onDelete('cascade');
           
            $table->foreign('factory_id')
                    ->references('id')
                    ->on('factories')
                    ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('book');
    }
}
