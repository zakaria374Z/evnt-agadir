<?php

namespace Database\Seeders;

use App\Enums\EtapeResult;
use App\Enums\EtapeType;
use App\Enums\EvenementPriority;
use App\Enums\EvenementStatus;
use App\Enums\EvenementType;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $org1 = User::where('email', 'org@agadir.test')->firstOrFail();
        $org2 = User::where('email', 'org2@agadir.test')->firstOrFail();

        $this->events($org1, [
            'Festival de musique de la Corniche',
            'Marché artisanal de Founty',
            'Tournoi de football d\'Anza',
            'Exposition culturelle à Talborjt',
            'Course populaire du front de mer',
            'Marché de nuit',
            'Journée du patrimoine',
            'Concert en plein air',
        ]);

        $this->events($org2, [
            'Tournoi de basket de quartier',
            'Fête de fin d\'année du club',
            'Marathon de la ville',
        ]);
    }

    private function events(User $organisateur, array $titles): void
    {
        $quartiers = ['Corniche', 'Founty', 'Anza', 'Talborjt'];

        foreach ($titles as $i => $title) {
            $status = EvenementStatus::cases()[$i % 5];
            $start = $i % 4 === 3 ? now()->subDays(rand(20, 40)) : now()->addDays(rand(10, 60));

            $evenement = $organisateur->evenements()->create([
                'title'                 => $title,
                'type'                  => collect(EvenementType::cases())->random(),
                'neighborhood'          => collect($quartiers)->random(),
                'address'               => $i % 2 === 0 ? 'Face à la plage' : null,
                'description'           => 'Événement ouvert au public, organisé avec le soutien d\'associations locales.',
                'expected_participants' => rand(50, 2000),
                'start_date'            => $start,
                'end_date'              => $start->copy()->addDays(rand(0, 2)),
                'status'                => $status,
                'priority'              => collect(EvenementPriority::cases())->random(),
            ]);

            if ($status !== EvenementStatus::Brouillon) {
                $evenement->etapes()->create([
                    'type'         => EtapeType::Depot,
                    'scheduled_at' => now()->subDays(7),
                    'notes'        => 'Dossier déposé avec les pièces demandées.',
                ]);
            }

            if (in_array($status, [EvenementStatus::EnExamen, EvenementStatus::Autorisee, EvenementStatus::Refusee], true)) {
                $evenement->etapes()->create([
                    'type'         => EtapeType::AutoriteLocale,
                    'scheduled_at' => now()->subDays(3),
                    'result'       => match ($status) {
                        EvenementStatus::Autorisee => EtapeResult::Favorable,
                        EvenementStatus::Refusee   => EtapeResult::Defavorable,
                        default                    => EtapeResult::FavorableAvecReserves,
                    },
                    'avis_notes'   => 'Avis rendu après examen du dossier.',
                ]);

                $evenement->etapes()->create([
                    'type'         => EtapeType::ProtectionCivile,
                    'scheduled_at' => now()->addDays(2),
                ]);
            }

            if ($status === EvenementStatus::Refusee) {
                $evenement->delete(); // une demande archivée
            }
        }
    }
}