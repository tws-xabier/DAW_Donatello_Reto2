<?php

namespace Database\Seeders;

use App\Models\Inscripcion;
use App\Models\Turno;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class InscripcionSeeder extends Seeder
{
    public function run(): void
    {
        $turnos = Turno::orderBy('fecha')->get();
        $ane = Usuario::where('email', 'ane@liasagarus.eus')->first();
        $unai = Usuario::where('email', 'unai@liasagarus.eus')->first();
        $marta = Usuario::where('email', 'marta@liasagarus.eus')->first();

        Inscripcion::create(['turno_id' => $turnos[0]->id, 'usuario_id' => $ane->id, 'estado' => 'inscrito']);
        Inscripcion::create(['turno_id' => $turnos[0]->id, 'usuario_id' => $unai->id, 'estado' => 'inscrito']);
        Inscripcion::create(['turno_id' => $turnos[1]->id, 'usuario_id' => $marta->id, 'estado' => 'inscrito']);
        Inscripcion::create(['turno_id' => $turnos[2]->id, 'usuario_id' => $ane->id, 'estado' => 'inscrito']);
    }
}
