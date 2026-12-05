<?php

namespace Tests\Feature;

use App\Models\Persona;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuditoriaPersonasTest extends TestCase
{
    use RefreshDatabase;

    public function test_auditoria_y_restauracion_con_dos_tokens(): void
    {
        $actorA = new User;
        $actorA->name = 'Administrador';
        $actorA->email = 'admin@example.test';
        $actorA->username = 'admin';
        $actorA->password = Hash::make('12345678');
        $actorA->save();
        $actorB = new User;
        $actorB->name = 'Editor';
        $actorB->email = 'editor@example.test';
        $actorB->username = 'editor';
        $actorB->password = Hash::make('12345678');
        $actorB->save();

        $tokenA = $this->postJson('/api/login', ['username' => 'admin', 'password' => '12345678'])->assertOk()->json('access_token');
        $tokenB = $this->postJson('/api/login', ['username' => 'editor', 'password' => '12345678'])->assertOk()->json('access_token');
        $datos = ['dni' => '0000000000002', 'nombre' => 'Ana López', 'fecha_nacimiento' => '2000-05-15'];

        $this->postJson('/api/personas', $datos)->assertUnauthorized();
        $creada = $this->withToken($tokenA)->postJson('/api/personas', $datos + ['created_by' => $actorB->id])->assertCreated()
            ->assertJsonPath('created_by', $actorA->id)->assertJsonPath('updated_by', null)->assertJsonPath('deleted_by', null);
        $id = $creada->json('id');
        $datos['nombre'] = 'Ana María';
        $this->withToken($tokenB)->putJson('/api/personas/'.$id, $datos)->assertOk()
            ->assertJsonPath('created_by', $actorA->id)->assertJsonPath('updated_by', $actorB->id);
        $this->withToken($tokenA)->deleteJson('/api/personas/'.$id)->assertNoContent();
        $this->assertSoftDeleted('personas', ['id' => $id, 'deleted_by' => $actorA->id, 'updated_by' => $actorB->id]);
        $this->withToken($tokenA)->getJson('/api/personas/'.$id)->assertNotFound();
        $this->withToken($tokenA)->getJson('/api/personas')->assertJsonMissing(['id' => $id]);
        $this->withToken($tokenA)->getJson('/api/personas/papelera')->assertOk()->assertJsonFragment(['id' => $id, 'deleted_by' => $actorA->id]);
        $this->withToken($tokenB)->postJson('/api/personas/'.$id.'/restaurar')->assertOk()
            ->assertJsonPath('deleted_by', null)->assertJsonPath('deleted_at', null)->assertJsonPath('updated_by', $actorB->id);
        $this->assertNotSoftDeleted('personas', ['id' => $id]);
        $this->withToken($tokenA)->getJson('/api/personas/'.$id)->assertOk();
        $this->expectException(\LogicException::class);
        Persona::findOrFail($id)->forceDelete();
    }
}
