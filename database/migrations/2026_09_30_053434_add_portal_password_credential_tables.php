<?php

use App\Enums\PasswordCredentialStatus;
use App\Enums\PortalPasswordTicketStatus;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('password_credential_status', 32)
                ->nullable()
                ->after('is_active')
                ->index();
        });

        Schema::create('user_security_answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->string('question_key', 64);
            $table->string('answer_hash');
            $table->timestamps();

            $table->unique(['user_id', 'question_key']);
        });

        Schema::create('portal_password_support_tickets', function (Blueprint $table): void {
            $table->id();
            $table->string('public_reference', 32)->unique();
            $table->foreignIdFor(User::class, 'subject_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('requested_username', 191);
            $table->string('portal_role', 16);
            $table->string('reason', 32);
            $table->string('status', 32)->default(PortalPasswordTicketStatus::Open->value);
            $table->text('requester_note')->nullable();
            $table->foreignIdFor(User::class, 'resolved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'subject_user_id']);
        });

        $this->backfillPasswordCredentialStatus();
    }

    public function down(): void
    {
        Schema::dropIfExists('portal_password_support_tickets');
        Schema::dropIfExists('user_security_answers');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('password_credential_status');
        });
    }

    private function backfillPasswordCredentialStatus(): void
    {
        $portalRoleIds = Role::query()
            ->whereIn('role_name', ['Patient', 'Nurse'])
            ->pluck('id');

        User::query()
            ->whereIn('role_id', $portalRoleIds)
            ->orderBy('id')
            ->each(function (User $user): void {
                if (Hash::check('password', $user->password)) {
                    $user->forceFill([
                        'password_credential_status' => PasswordCredentialStatus::PendingSetup,
                    ])->saveQuietly();

                    return;
                }

                $user->forceFill([
                    'password_credential_status' => PasswordCredentialStatus::Active,
                ])->saveQuietly();
            });
    }
};
