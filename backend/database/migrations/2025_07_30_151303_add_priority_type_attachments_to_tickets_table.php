<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('tickets', function (Blueprint $table) {
        $table->string('priority')->after('description');
        $table->string('ticket_type')->after('priority');
        $table->string('ticket_attachments')->nullable()->after('ticket_type');
    });
}

public function down()
{
    Schema::table('tickets', function (Blueprint $table) {
        $table->dropColumn(['priority', 'ticket_type', 'ticket_attachments']);
    });
}

};
