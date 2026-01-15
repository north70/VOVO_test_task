<?php

namespace Tests\Unit\Service;

use App\Models\Organization;
use App\Repository\Contract\OrganizationRepositoryContract;
use App\Service\Contract\ActivityServiceContract;
use App\Service\Contract\BuildingServiceContract;
use App\Service\OrganizationService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Mockery;
use Tests\UnitTestCase;

use function Pest\Faker\fake;

uses(UnitTestCase::class)
    ->group('unit', 'service', 'organization');

beforeEach(function () {
    $this->organizationRepository = Mockery::mock(OrganizationRepositoryContract::class);
    $this->buildingService = Mockery::mock(BuildingServiceContract::class);
    $this->activityService = Mockery::mock(ActivityServiceContract::class);
    $this->service = new OrganizationService(
        $this->organizationRepository,
        $this->buildingService,
        $this->activityService
    );
});

test('OrganizationService - find: success', function () {
    $id = fake()->randomDigit();
    $organization = Organization::factory()->state(['building_id' => 1])->withID($id)->make();

    $this->organizationRepository->expects('find')
        ->withArgs([$id])
        ->andReturn($organization);

    $result = $this->service->find($id);

    expect($result)->toBeInstanceOf(Organization::class)->toEqual($organization);
});

test('OrganizationService - find: not found', function () {
    $id = fake()->randomDigit();

    $this->organizationRepository->expects('find')
        ->withArgs([$id])
        ->andThrow(ModelNotFoundException::class);

    expect(fn () => $this->service->find($id))->toThrow(ModelNotFoundException::class);
});

test('OrganizationService - searchByBuildingID', function () {
    $buildingID = fake()->randomDigit();
    $organizations = Organization::factory()->state(['building_id' => 1])->count(2)->make();

    $this->organizationRepository->expects('searchByBuildingIDs')
        ->withArgs([[$buildingID]])
        ->andReturn($organizations);

    $result = $this->service->searchByBuildingID($buildingID);

    expect($result)->toEqual($organizations);
});

test('OrganizationService - searchByActivityID', function () {
    $activityID = fake()->randomDigit();
    $organizations = Organization::factory()->state(['building_id' => 1])->count(2)->make();

    $this->organizationRepository->expects('searchByActivityIDs')
        ->withArgs([[$activityID]])
        ->andReturn($organizations);

    $result = $this->service->searchByActivityID($activityID);

    expect($result)->toEqual($organizations);
});

test('OrganizationService - getAll', function (EloquentCollection $response) {
    $this->organizationRepository->expects('getAll')
        ->andReturn($response);

    $result = $this->service->getAll();

    expect($result)->toBeInstanceOf(Collection::class)->toEqual($response);
})->with([
    'success' => fn () => EloquentCollection::make(Organization::factory()->state(['building_id' => 1])->count(2)->make()),
    'empty' => fn () => EloquentCollection::make([])
]);

test('OrganizationService - searchByDistance', function () {
    $latitude = fake()->latitude();
    $longitude = fake()->longitude();
    $distance = fake()->numberBetween(100, 1000);
    $buildingIDs = [fake()->randomDigit(), fake()->randomDigit()];
    $organizations = Organization::factory()->state(['building_id' => 1])->count(2)->make();

    $this->buildingService->expects('searchIDsByDistance')
        ->withArgs([$latitude, $longitude, $distance])
        ->andReturn($buildingIDs);

    $this->organizationRepository->expects('searchByBuildingIDs')
        ->withArgs([$buildingIDs])
        ->andReturn($organizations);

    $result = $this->service->searchByDistance($latitude, $longitude, $distance);

    expect($result)->toEqual($organizations);
});

test('OrganizationService - searchBySquare', function () {
    $latMin = fake()->latitude();
    $lonMin = fake()->longitude();
    $latMax = fake()->latitude();
    $lonMax = fake()->longitude();
    $buildingIDs = [fake()->randomDigit(), fake()->randomDigit()];
    $organizations = Organization::factory()->state(['building_id' => 1])->count(2)->make();

    $this->buildingService->expects('searchIDsBySquare')
        ->withArgs([$latMin, $lonMin, $latMax, $lonMax])
        ->andReturn($buildingIDs);

    $this->organizationRepository->expects('searchByBuildingIDs')
        ->withArgs([$buildingIDs])
        ->andReturn($organizations);

    $result = $this->service->searchBySquare($latMin, $lonMin, $latMax, $lonMax);

    expect($result)->toEqual($organizations);
});

test('OrganizationService - searchByActivityName', function () {
    $name = fake()->word();
    $activityIDs = [fake()->randomDigit(), fake()->randomDigit()];
    $organizations = Organization::factory()->state(['building_id' => 1])->count(2)->make();

    $this->activityService->expects('searchIDsByName')
        ->withArgs([$name])
        ->andReturn($activityIDs);

    $this->organizationRepository->expects('searchByActivityIDs')
        ->withArgs([$activityIDs])
        ->andReturn($organizations);

    $result = $this->service->searchByActivityName($name);

    expect($result)->toEqual($organizations);
});

test('OrganizationService - searchByName', function () {
    $name = fake()->word();
    $organizations = Organization::factory()->state(['building_id' => 1])->count(2)->make();

    $this->organizationRepository->expects('searchByName')
        ->withArgs([$name])
        ->andReturn($organizations);

    $result = $this->service->searchByName($name);

    expect($result)->toEqual($organizations);
});
