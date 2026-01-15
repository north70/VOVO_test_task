<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Activity;
use App\Models\Building;
use App\Models\Organization;
use App\Service\Contract\OrganizationServiceContract;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Mockery;
use Tests\UnitTestCase;

use function Pest\Laravel\get;

uses(UnitTestCase::class)->group('unit', 'controller', 'organization');

const API_KEY_HEADER = ['X-API-KEY' => 'test-api-key'];

beforeEach(function () {
    $this->organizationService = Mockery::mock(OrganizationServiceContract::class);
    $this->app->instance(OrganizationServiceContract::class, $this->organizationService);
});

// Tests for show() method (already provided)
test('GET /api/organizations/{id}: 200', function () {
    $id = fake()->randomDigit();

    /** @var Building $building */
    $building = Building::factory()
        ->withID(10)
        ->make();

    /** @var Activity $activities */
    $activities = Activity::factory()
        ->count(2)
        ->withID(20)
        ->make();

    /** @var Organization $organization */
    $organization = Organization::factory()
        ->withID($id)
        ->make(['building_id' => $building->id]);

    $organization->setRelation('building', $building);
    $organization->setRelation('activities', $activities);

    $this->organizationService
        ->expects('find')
        ->withArgs([$id])
        ->andReturn($organization);

    get(
        uri: '/api/organizations/' . $id,
        headers: API_KEY_HEADER
    )
        ->assertOk()
        ->assertJson([
            'data' => [
                'id' => $id,
                'name' => $organization->name,
                'phones' => $organization->phones,
                'building' => [
                    'id' => $building->id,
                    'address' => $building->address,
                    'latitude' => $building->location->getLatitude(),
                    'longitude' => $building->location->getLongitude(),
                ],
                'activities' => [
                    [
                        'id' => $activities[0]->id,
                        'name' => $activities[0]->name,
                    ],
                    [
                        'id' => $activities[1]->id,
                        'name' => $activities[1]->name,
                    ]
                ]
            ]
        ])
        ->assertJsonStructure([
            'data' => [
                'name',
                'phones',
                'building' => [
                    'id',
                    'address',
                    'latitude',
                    'longitude',
                ],
                'activities' => [
                    [
                        'id',
                        'name',
                    ]
                ]
            ],
        ]);
});


test('GET /api/organizations/{id}: 404', function () {
    $id = fake()->randomDigit();

    $this->organizationService
        ->expects('find')
        ->withArgs([$id])
        ->andThrow(ModelNotFoundException::class);

    get(
        uri: '/api/organizations/' . $id,
        headers: API_KEY_HEADER
    )
        ->assertNotFound();
});

test('GET /api/organizations/{id}: 401', function () {
    get(uri: '/api/organizations/' . fake()->randomNumber(5, true))->assertUnauthorized();
});

// Tests for index() method
test('GET /api/organizations: 200', function () {
    $building = Building::factory()->withID(1)->make();
    $activities = Activity::factory()->count(2)->withID(1)->make();
    $organizations = Organization::factory()->count(3)->make(['building_id' => $building->id])
        ->each(function (Organization $organization) use ($building, $activities) {
            $organization->setRelation('building', $building);
            $organization->setRelation('activities', $activities);
        });
    $organizations = new EloquentCollection($organizations);

    $this->organizationService->expects('getAll')->andReturn($organizations);

    $expectedJson = respJson($organizations);

    get(uri: '/api/organizations', headers: API_KEY_HEADER)
        ->assertOk()
        ->assertJson($expectedJson)
        ->assertJsonStructure(jsonStruct());
});

test('GET /api/organizations: 401', function () {
    get(uri: '/api/organizations')->assertUnauthorized();
});

// Tests for searchByBuilding() method
test('GET /api/organizations/search-by/building: 200', function () {
    $building = Building::factory()->withID(fake()->randomNumber(5, true))->make();
    $activities = Activity::factory()->count(2)->withID(1)->make();
    $organizations = Organization::factory()->count(2)->make(['building_id' => $building->id])
        ->each(function (Organization $organization) use ($building, $activities) {
            $organization->setRelation('building', $building);
            $organization->setRelation('activities', $activities);
        });
    $organizations = new EloquentCollection($organizations);

    $this->organizationService->expects('searchByBuildingID')->withArgs([$building->id])->andReturn($organizations);

    get(uri: '/api/organizations/search-by/building?building_id=' . $building->id, headers: API_KEY_HEADER)
        ->assertOk()
        ->assertJson(respJson($organizations))
        ->assertJsonStructure(jsonStruct());
});

test('GET /api/organizations/search-by/building: 422', function () {
    get(uri: '/api/organizations/search-by/building?building_id=abc', headers: API_KEY_HEADER)
        ->assertStatus(422);
});

test('GET /api/organizations/search-by/building: 401', function () {
    get(uri: '/api/organizations/search-by/building?building_id=1')->assertUnauthorized();
});

// ... similar tests for other search methods ...

test('GET /api/organizations/search-by/activity: 200', function () {
    $activityID = fake()->randomNumber(5, true);
    $building = Building::factory()->withID(1)->make();
    $activities = Activity::factory()->count(2)->withID($activityID)->make();
    $organizations = Organization::factory()->count(2)->make(['building_id' => $building->id])
        ->each(function (Organization $organization) use ($building, $activities) {
            $organization->setRelation('building', $building);
            $organization->setRelation('activities', $activities);
        });
    $organizations = new EloquentCollection($organizations);

    $this->organizationService->expects('searchByActivityID')->withArgs([$activityID])->andReturn($organizations);

    get(uri: '/api/organizations/search-by/activity?activity_id=' . $activityID, headers: API_KEY_HEADER)
        ->assertOk()
        ->assertJson(respJson($organizations))
        ->assertJsonStructure(jsonStruct());
});

test('GET /api/organizations/search-by/activity: 422', function () {
    get(uri: '/api/organizations/search-by/activity?activity_id=abc', headers: API_KEY_HEADER)
        ->assertStatus(422);
});

test('GET /api/organizations/search-by/activity: 401', function () {
    get(uri: '/api/organizations/search-by/activity?activity_id=1')->assertUnauthorized();
});

test('GET /api/organizations/search-by/activity-name: 200', function () {
    $name = fake()->realTextBetween(minNbChars: 3);
    $building = Building::factory()->withID(1)->make();
    $activities = Activity::factory()->count(2)->withID(1)->make();
    $organizations = Organization::factory()->count(2)->make(['building_id' => $building->id])
        ->each(function (Organization $organization) use ($building, $activities) {
            $organization->setRelation('building', $building);
            $organization->setRelation('activities', $activities);
        });
    $organizations = new EloquentCollection($organizations);

    $this->organizationService->expects('searchByActivityName')
        ->withArgs([$name])->andReturn($organizations);

    get(uri: '/api/organizations/search-by/activity-name?name=' . $name, headers: API_KEY_HEADER)
        ->assertOk()
        ->assertJson(respJson($organizations))
        ->assertJsonStructure(jsonStruct());
});

test('GET /api/organizations/search-by/distance: 200', function () {
    $lat = fake()->latitude();
    $lon = fake()->longitude();
    $dist = fake()->randomNumber(4);

    $building = Building::factory()->withID(1)->make();
    $activities = Activity::factory()->count(2)->withID(1)->make();
    $organizations = Organization::factory()->count(2)->make(['building_id' => $building->id])
        ->each(function (Organization $organization) use ($building, $activities) {
            $organization->setRelation('building', $building);
            $organization->setRelation('activities', $activities);
        });
    $organizations = new EloquentCollection($organizations);

    $this->organizationService->expects('searchByDistance')->withArgs([$lat, $lon, $dist])->andReturn($organizations);

    get(uri: "/api/organizations/search-by/distance?latitude=$lat&longitude=$lon&distance=$dist", headers: API_KEY_HEADER)
        ->assertOk()
        ->assertJson(respJson($organizations))
        ->assertJsonStructure(jsonStruct());
});

test('GET /api/organizations/search-by/square: 200', function () {
    $latMin = fake()->latitude();
    $lonMin = fake()->longitude();
    $latMax = fake()->latitude();
    $lonMax = fake()->longitude();

    $building = Building::factory()->withID(1)->make();
    $activities = Activity::factory()->count(2)->withID(1)->make();
    $organizations = Organization::factory()->count(2)->make(['building_id' => $building->id])
        ->each(function (Organization $organization) use ($building, $activities) {
            $organization->setRelation('building', $building);
            $organization->setRelation('activities', $activities);
        });
    $organizations = new EloquentCollection($organizations);

    $this->organizationService->expects('searchBySquare')->withArgs([$latMin, $lonMin, $latMax, $lonMax])->andReturn($organizations);

    get(uri: "/api/organizations/search-by/square?lat_min=$latMin&lon_min=$lonMin&lat_max=$latMax&lon_max=$lonMax", headers: API_KEY_HEADER)
        ->assertOk()
        ->assertJson(respJson($organizations))
        ->assertJsonStructure(jsonStruct());
});

/**
 * @param EloquentCollection $organizations
 * @return array
 */
function respJson(EloquentCollection $organizations): array
{
    return [
        'data' => $organizations->map(fn (Organization $organization) => [
            'id' => $organization->id,
            'name' => $organization->name,
            'phones' => $organization->phones,
            'building' => [
                'id' => $organization->building->id,
                'address' => $organization->building->address,
                'latitude' => $organization->building->location->getLatitude(),
                'longitude' => $organization->building->location->getLongitude(),
            ],
            'activities' => $organization->activities->map(fn (Activity $activity) => [
                'id' => $activity->id,
                'name' => $activity->name,
            ])->toArray()
        ])->toArray()
    ];
}

function jsonStruct(): array
{
    return [
        'data' => [
            '*' => [
                'id',
                'name',
                'phones',
                'building' => [
                    'id',
                    'address',
                    'latitude',
                    'longitude',
                ],
                'activities' => [
                    '*' => [
                        'id',
                        'name',
                    ]
                ]
            ]
        ]
    ];
}
