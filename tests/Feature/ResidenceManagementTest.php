<?php

namespace Tests\Feature;

use App\Models\Residence;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResidenceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_manager_can_own_multiple_residences(): void
    {
        $manager = User::factory()->create();

        $residence1 = Residence::create([
            'owner_id' => $manager->id,
            'name' => 'Hotel Abidjan',
            'code' => 'HOTEL-ABJ',
            'type' => 'hotel',
            'city' => 'Abidjan',
        ]);

        $residence2 = Residence::create([
            'owner_id' => $manager->id,
            'name' => 'Residence Cocody',
            'code' => 'RES-COC',
            'type' => 'residence',
            'city' => 'Abidjan',
        ]);

        $this->assertCount(
            2,
            $manager->ownedResidences
        );

        $this->assertEquals(
            $manager->id,
            $residence1->owner_id
        );

        $this->assertEquals(
            $manager->id,
            $residence2->owner_id
        );
    }

    public function test_a_collaborator_can_be_assigned_to_multiple_residences(): void
    {
        $owner = User::factory()->create();

        $collaborator = User::factory()->create();

        $residence1 = Residence::create([
            'owner_id' => $owner->id,
            'name' => 'Hotel Plateau',
            'code' => 'HOT-PLT',
            'type' => 'hotel',
            'city' => 'Abidjan',
        ]);

        $residence2 = Residence::create([
            'owner_id' => $owner->id,
            'name' => 'Hotel Marcory',
            'code' => 'HOT-MAR',
            'type' => 'hotel',
            'city' => 'Abidjan',
        ]);

        $collaborator->residences()->attach([
            $residence1->id => [
                'status' => 'active',
                'joined_at' => now(),
            ],
            $residence2->id => [
                'status' => 'active',
                'joined_at' => now(),
            ],
        ]);

        $this->assertCount(
            2,
            $collaborator->residences
        );
    }

    public function test_a_residence_has_one_owner(): void
    {
        $owner = User::factory()->create();

        $residence = Residence::create([
            'owner_id' => $owner->id,
            'name' => 'Hotel Test',
            'code' => 'HOT-TEST',
            'type' => 'hotel',
            'city' => 'Abidjan',
        ]);

        $this->assertInstanceOf(
            User::class,
            $residence->owner
        );

        $this->assertEquals(
            $owner->id,
            $residence->owner->id
        );
    }
}
