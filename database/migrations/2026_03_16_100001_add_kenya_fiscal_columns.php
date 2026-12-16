<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $p = config('vanadi-account.table_prefix', 'vanadi_');

        Schema::table($p.'companies', function (Blueprint $table): void {
            $table->string('kra_pin', 20)->nullable()->after('country_code');
            $table->string('etims_branch_id', 8)->nullable()->after('kra_pin');
            $table->string('etims_device_serial')->nullable()->after('etims_branch_id');
            $table->string('etims_sdc_id')->nullable()->after('etims_device_serial');
            $table->text('etims_cmc_key')->nullable()->after('etims_sdc_id');
        });

        Schema::create($p.'branches', function (Blueprint $table) use ($p): void {
            $table->id();
            $table->foreignId('company_id')->constrained($p.'companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('etims_bhf_id', 8);
            $table->boolean('is_headquarters')->default(false);
            $table->timestamps();
            $table->unique(['company_id', 'etims_bhf_id']);
        });

        Schema::table($p.'partners', function (Blueprint $table): void {
            $table->string('kra_pin', 20)->nullable()->after('vat');
            $table->string('etims_branch_id', 8)->nullable()->after('kra_pin');
        });

        Schema::table($p.'products', function (Blueprint $table): void {
            $table->string('etims_item_cd', 32)->nullable()->after('default_code');
            $table->string('etims_item_cls_cd', 16)->nullable()->after('etims_item_cd');
            $table->string('etims_pkg_unit_cd', 8)->nullable()->after('etims_item_cls_cd');
            $table->string('etims_qty_unit_cd', 8)->nullable()->after('etims_pkg_unit_cd');
            $table->string('etims_origin_country', 2)->nullable()->after('etims_qty_unit_cd');
            $table->string('etims_product_type', 8)->nullable()->after('etims_origin_country');
        });
    }

    public function down(): void
    {
        $p = config('vanadi-account.table_prefix', 'vanadi_');

        Schema::table($p.'products', function (Blueprint $table): void {
            $table->dropColumn([
                'etims_item_cd',
                'etims_item_cls_cd',
                'etims_pkg_unit_cd',
                'etims_qty_unit_cd',
                'etims_origin_country',
                'etims_product_type',
            ]);
        });

        Schema::table($p.'partners', function (Blueprint $table): void {
            $table->dropColumn(['kra_pin', 'etims_branch_id']);
        });

        Schema::dropIfExists($p.'branches');

        Schema::table($p.'companies', function (Blueprint $table): void {
            $table->dropColumn([
                'kra_pin',
                'etims_branch_id',
                'etims_device_serial',
                'etims_sdc_id',
                'etims_cmc_key',
            ]);
        });
    }
};
