<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\UserService;
use App\Repositories\UserRepository;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Mockery;

class UserServiceTest extends TestCase
{
    public function test_get_users_returns_collection()
    {
        $repo = Mockery::mock(UserRepository::class);
        $repo->shouldReceive('getAll')->once()->andReturn(new Collection([new User(['name' => 'Teste'])]));

        $service = new UserService($repo);
        $users = $service->getUsers();

        $this->assertInstanceOf(Collection::class, $users);
        $this->assertEquals('Teste', $users->first()->name);
    }

    public function test_find_user_returns_user()
    {
        $repo = Mockery::mock(UserRepository::class);
        $userMock = new User(['name' => 'Teste']);
        $userMock->id = 1;
        $repo->shouldReceive('findById')->with(1)->andReturn($userMock);

        $service = new UserService($repo);
        $user = $service->findUser(1);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals(1, $user->id);
    }

    public function test_find_user_returns_null_if_not_found()
    {
        $repo = Mockery::mock(UserRepository::class);
        $repo->shouldReceive('findById')->with(999)->andReturn(null);

        $service = new UserService($repo);
        $user = $service->findUser(999);

        $this->assertNull($user);
    }

    public function test_create_user_returns_user()
    {
        $repo = Mockery::mock(UserRepository::class);
        $repo->shouldReceive('create')->once()->with([
            'name' => 'Novo',
            'email' => 'novo@teste.com',
            'password' => 'pass1234',
        ])->andReturn(new User(['name' => 'Novo', 'email' => 'novo@teste.com']));

        $service = new UserService($repo);
        $user = $service->createUser([
            'name' => 'Novo',
            'email' => 'novo@teste.com',
            'password' => 'pass1234',
        ]);

        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals('Novo', $user->name);
    }

    public function test_update_user_returns_updated_user()
    {
        $repo = Mockery::mock(UserRepository::class);
        $user = new User(['id' => 1, 'name' => 'Antigo']);
        $repo->shouldReceive('update')->once()->with($user, ['name' => 'Atualizado'])->andReturn(new User(['id' => 1, 'name' => 'Atualizado']));

        $service = new UserService($repo);
        $updated = $service->updateUser($user, ['name' => 'Atualizado']);

        $this->assertInstanceOf(User::class, $updated);
        $this->assertEquals('Atualizado', $updated->name);
    }

    public function test_delete_user_returns_true()
    {
        $repo = Mockery::mock(UserRepository::class);
        $user = new User(['id' => 1]);
        $repo->shouldReceive('delete')->once()->with($user)->andReturn(true);

        $service = new UserService($repo);
        $result = $service->deleteUser($user);

        $this->assertTrue($result);
    }

    public function test_delete_user_returns_false_if_not_found()
    {
        $repo = Mockery::mock(UserRepository::class);
        $user = new User(['id' => 999]);
        $repo->shouldReceive('delete')->once()->with($user)->andReturn(false);

        $service = new UserService($repo);
        $result = $service->deleteUser($user);

        $this->assertFalse($result);
    }
}