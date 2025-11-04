<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
              if (!Schema::hasColumn('orders', 'order_number',)) {
                $table->string('order_number')->unique()->after('id');
            }
          
           
          if (!Schema::hasColumn('orders', 'subtotal',)) {
                $table->decimal('subtotal')->unique()->after('total_price');
            }

 if (!Schema::hasColumn('orders', 'tax',)) {
                $table->decimal('tax')->unique()->after('subtotal');
            }


 if (!Schema::hasColumn('orders', 'service_fee',)) {
                $table->decimal('service_fee')->unique()->after('tax');
            }


   
 
    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
               if (Schema::hasColumn('orders', 'order_number')) {
                $table->dropColumn('order_number');
            }
  if (Schema::hasColumn('orders', 'subtotal')) {
                $table->dropColumn('subtotal');
            }

  if (Schema::hasColumn('orders', 'tax')) {
                $table->dropColumn('tax');
            }

  if (Schema::hasColumn('orders', 'service_fee')) {
                $table->dropColumn('service_fee');
            }

         
        });
    }
};
