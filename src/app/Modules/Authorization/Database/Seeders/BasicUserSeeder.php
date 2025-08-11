<?php

namespace App\Modules\Authorization\Database\Seeders;

use App\Modules\Authorization\Models\UserAuthorizationByECP;
use Illuminate\Support\Facades\DB;
use App\Modules\Authorization\Models\User;
use App\Modules\Core\Database\Seeders\BaseSeeder;
use App\Modules\Authorization\Models\HasQRCode;
use App\Modules\Authorization\UseCases\STD\GenerateQRCode;

final class BasicUserSeeder extends BaseSeeder
{
    private User $user;

    protected string $moduleTitle = 'authorization';

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::transaction(function () {
            foreach($this->data as $modelOfRole => $users) {
                $this->seedUserWithSelectedRole($modelOfRole, $users);
            }
        });
    }

    private function seedUserWithSelectedRole(string $namespaceOfModel, array $rawDaraOfUser): void
    {
        foreach($rawDaraOfUser as $dataOfUser) {
            if($this->isNotExistsUser($dataOfUser['user']['email'])) {
                $role = $namespaceOfModel::create($dataOfUser['role']);
                $this->createBaseUser(array_merge($dataOfUser['user'], ['role_uuid' => $role->uuid]));

                $this->user->role()->save($role);

                if (isset($dataOfUser['ecp'])) {
                    $this->createAuthorizationByECP($this->user, $dataOfUser['ecp']);
                }

                if($role instanceof HasQRCode) {
                    (new GenerateQRCode($role))->handle();
                }

                $this->sendOutputAboutCreatedUser();
            }
        }
    }

    private function createBaseUser(array $baseUser): void
    {
        $baseUser['password'] = bcrypt($baseUser['password']);

        $this->user = User::create($baseUser);
    }

    private function createAuthorizationByECP($user, $data): void
    {
        UserAuthorizationByECP::create([
            'user_uuid' => $user->getKey(),
            'key' => $data['key'],
        ]);
    }

    private function sendOutputAboutCreatedUser(): void
    {
        $this->command->info("Created new user, email:'{$this->user->email}', role:'{$this->user->role}'");
    }

    private function isNotExistsUser(string $email): bool
    {
        return !User::where('email', $email)->exists();
    }
}
