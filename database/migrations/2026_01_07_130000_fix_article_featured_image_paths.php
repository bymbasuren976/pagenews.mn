<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Fix existing image paths that have /storage/ prefix
        DB::table('articles')
            ->where('featured_image', 'LIKE', '/storage/%')
            ->update([
                'featured_image' => DB::raw("REPLACE(featured_image, '/storage/', '')")
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert the changes if needed
        DB::table('articles')
            ->whereNotNull('featured_image')
            ->where('featured_image', 'NOT LIKE', '/storage/%')
            ->update([
                'featured_image' => DB::raw("CONCAT('/storage/', featured_image)")
            ]);
    }
};
