<?php
// database/migrations/2026_07_24_170634_add_settings_columns_to_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Check if column exists before adding
            
            // Profile fields
            if (!Schema::hasColumn('users', 'location')) {
                $table->string('location')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'profession')) {
                $table->string('profession')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'company')) {
                $table->string('company')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'profile_visibility')) {
                $table->string('profile_visibility')->default('private');
            }
            
            // Notification preferences
            if (!Schema::hasColumn('users', 'push_notifications')) {
                $table->boolean('push_notifications')->default(true);
            }
            
            if (!Schema::hasColumn('users', 'email_notifications')) {
                $table->boolean('email_notifications')->default(true);
            }
            
            if (!Schema::hasColumn('users', 'whatsapp_notifications')) {
                $table->boolean('whatsapp_notifications')->default(true);
            }
            
            if (!Schema::hasColumn('users', 'project_update_frequency')) {
                $table->string('project_update_frequency')->default('daily');
            }
            
            if (!Schema::hasColumn('users', 'promotions')) {
                $table->boolean('promotions')->default(false);
            }
            
            if (!Schema::hasColumn('users', 'newsletters')) {
                $table->boolean('newsletters')->default(true);
            }
            
            if (!Schema::hasColumn('users', 'price_alerts')) {
                $table->boolean('price_alerts')->default(true);
            }
            
            if (!Schema::hasColumn('users', 'weekly_reports')) {
                $table->boolean('weekly_reports')->default(true);
            }
            
            // Privacy settings
            if (!Schema::hasColumn('users', 'allow_recommendations')) {
                $table->boolean('allow_recommendations')->default(true);
            }
            
            if (!Schema::hasColumn('users', 'allow_analytics')) {
                $table->boolean('allow_analytics')->default(true);
            }
            
            if (!Schema::hasColumn('users', 'personalized')) {
                $table->boolean('personalized')->default(true);
            }
            
            if (!Schema::hasColumn('users', 'search_visibility')) {
                $table->string('search_visibility')->default('visible');
            }
            
            // Security
            if (!Schema::hasColumn('users', 'two_factor_method')) {
                $table->string('two_factor_method')->default('disabled');
            }
            
            // Subscription
            if (!Schema::hasColumn('users', 'subscription_plan')) {
                $table->string('subscription_plan')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'subscription_price')) {
                $table->string('subscription_price')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'location', 'profession', 'company', 'profile_visibility',
                'push_notifications', 'email_notifications', 'whatsapp_notifications',
                'project_update_frequency', 'promotions', 'newsletters',
                'price_alerts', 'weekly_reports',
                'allow_recommendations', 'allow_analytics', 'personalized',
                'search_visibility', 'two_factor_method',
                'subscription_plan', 'subscription_price'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};