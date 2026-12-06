<?php

namespace Modules\Core\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Modules\Core\Enums\Role;
use Tests\TestCase;

class AccesInitiauxTest extends TestCase
{
    use RefreshDatabase;

    private function fichier(string $contenu): string
    {
        $relatif = 'storage/framework/testing/acces-'.uniqid().'.env';
        @mkdir(base_path('storage/framework/testing'), 0777, true);
        file_put_contents(base_path($relatif), $contenu);

        return $relatif;
    }

    public function test_le_script_cree_le_super_admin_et_l_administrateur(): void
    {
        $fichier = $this->fichier("SUPERADMIN_EMAIL=super@exemple.test\nSUPERADMIN_MOT_DE_PASSE=\"Exemple-Super-2030!\"\nADMIN_NOM=\"KEYMAN Constant\"\nADMIN_EMAIL=admin@exemple.test\nADMIN_MOT_DE_PASSE=Exemple-Admin-2030\n");

        $this->artisan('donalde:acces', ['fichier' => $fichier])->assertSuccessful();

        $super = User::query()->where('email', 'super@exemple.test')->firstOrFail();
        $admin = User::query()->where('email', 'admin@exemple.test')->firstOrFail();
        $this->assertSame(Role::SuperAdmin, $super->role);
        $this->assertSame(Role::Proprietaire, $admin->role);
        $this->assertTrue(Hash::check('Exemple-Super-2030!', $super->password));

        $admin->forceFill(['password' => 'Change-Par-Lui-2027'])->save();
        $this->artisan('donalde:acces', ['fichier' => $fichier])->assertSuccessful();
        $this->assertTrue(Hash::check('Change-Par-Lui-2027', $admin->fresh()->password));

        unlink(base_path($fichier));
    }

    public function test_un_fichier_ecrit_sous_windows_est_lu_correctement(): void
    {
        $fichier = $this->fichier("\u{FEFF}SUPERADMIN_EMAIL=super@exemple.test\r\nSUPERADMIN_MOT_DE_PASSE=Exemple#Diese#2030\r\nADMIN_EMAIL=admin@exemple.test\r\nADMIN_MOT_DE_PASSE=Exemple-Admin-2030\r\n");

        $this->artisan('donalde:acces', ['fichier' => $fichier])->assertSuccessful();

        $super = User::query()->where('email', 'super@exemple.test')->firstOrFail();
        $this->assertTrue(Hash::check('Exemple#Diese#2030', $super->password));

        unlink(base_path($fichier));
    }

    public function test_sans_fichier_les_acces_du_env_sont_utilises(): void
    {
        config(['core.acces' => [
            'SUPERADMIN_EMAIL' => 'super@exemple.test',
            'SUPERADMIN_MOT_DE_PASSE' => 'Exemple-Super-2030!',
            'ADMIN_EMAIL' => 'admin@exemple.test',
            'ADMIN_MOT_DE_PASSE' => 'Exemple-Admin-2030',
        ]]);

        $this->artisan('donalde:acces', ['fichier' => 'storage/framework/testing/absent.env', '--auto' => true])->assertSuccessful();

        $admin = User::query()->where('email', 'admin@exemple.test')->firstOrFail();
        $this->assertSame(Role::Proprietaire, $admin->role);
        $this->assertTrue(Hash::check('Exemple-Admin-2030', $admin->password));
    }

    public function test_apres_migration_sans_acces_renseignes_rien_n_est_cree(): void
    {
        config(['core.acces' => []]);

        $this->artisan('donalde:acces', ['fichier' => 'storage/framework/testing/absent.env', '--auto' => true])->assertSuccessful();
        $this->artisan('donalde:acces', ['fichier' => 'storage/framework/testing/absent.env'])->assertFailed();

        $this->assertSame(0, User::query()->count());
    }

    public function test_apres_migration_un_compte_existant_n_est_pas_modifie(): void
    {
        $fichier = $this->fichier("SUPERADMIN_EMAIL=super@exemple.test\nSUPERADMIN_MOT_DE_PASSE=Exemple-Super-2030\nADMIN_EMAIL=admin@exemple.test\nADMIN_MOT_DE_PASSE=Exemple-Admin-2030\n");
        $super = User::factory()->create(['email' => 'super@exemple.test', 'password' => 'Change-Par-Lui-2027', 'role' => Role::Proprietaire]);

        $this->artisan('donalde:acces', ['fichier' => $fichier, '--auto' => true])->assertSuccessful();

        $this->assertTrue(Hash::check('Change-Par-Lui-2027', $super->fresh()->password));
        $this->assertSame(Role::Proprietaire, $super->fresh()->role);
        $this->assertTrue(User::query()->where('email', 'admin@exemple.test')->exists());

        unlink(base_path($fichier));
    }

    public function test_un_fichier_incomplet_est_refuse(): void
    {
        $fichier = $this->fichier("SUPERADMIN_EMAIL=pas-un-email\nSUPERADMIN_MOT_DE_PASSE=court\n");

        $this->artisan('donalde:acces', ['fichier' => $fichier])->assertFailed();
        $this->assertSame(0, User::query()->count());

        unlink(base_path($fichier));
    }

    public function test_l_utilisateur_change_son_mot_de_passe(): void
    {
        Http::fake(['api.pwnedpasswords.com/*' => Http::response('')]);
        $utilisateur = User::factory()->create(['password' => 'Exemple-Initial-2030']);

        $this->actingAs($utilisateur)->put(route('core.securite.mot-de-passe'), [
            'mot_de_passe_actuel' => 'mauvais',
            'password' => 'Nouveau-Secret-2027',
            'password_confirmation' => 'Nouveau-Secret-2027',
        ])->assertSessionHasErrors('mot_de_passe_actuel');

        $this->put(route('core.securite.mot-de-passe'), [
            'mot_de_passe_actuel' => 'Exemple-Initial-2030',
            'password' => 'Nouveau-Secret-2027',
            'password_confirmation' => 'Nouveau-Secret-2027',
        ])->assertSessionHas('succes');

        $this->assertTrue(Hash::check('Nouveau-Secret-2027', $utilisateur->fresh()->password));
    }
}
