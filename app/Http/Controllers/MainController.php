<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\Record;
use Illuminate\Validation\Rule;

class MainController extends Controller
{
    public function index()
    {
        $records = Record::all();
        return view('records.index', compact('records'));
    }

    public function create()
    {
        return view('records.create');


    }


    public function store()
    {
        $data = request()->validate([
            'city' => 'string',
            'date' => [
                'required',
                Rule::date()->format('Y-m-d'),
            ],
            'max' => 'integer',
            'min' => 'integer',
            'osadki' => 'decimal:1'
        ]);





        Record::create($data);
        return redirect()->route('weather.index');


    }

    public function edit(Record $record)
    {
        return view('records.edit', compact('record'));

    }
    public function update(Record $record)
    {
        $data = request()->validate([
            'city' => 'string',
            'date' => [
                'required',
                Rule::date()->format('Y-m-d'),
            ],
            'max' => 'integer',
            'min' => 'integer',
            'osadki' => 'decimal:1'
        ]);
        $record->update($data);
        return redirect()->route('weather.index');


    }
    public function destroy(Record $record)
    {
        $record->delete();
        return redirect()->route('weather.index');
        //dd(111);

    }
    public function firstOrCreate()
    {
        $record = Record::firstOrCreate([
            'city' => 'Минусинкс'
        ], [
            'city' => 'Минусинкс',
            'date' => '11.11.1111',
            'max' => '11',
            'min' => '1',
            'osadki' => '1',
        ]);

        dump($record->city);
    }

    public function UpdateOrCreate()
    {
        $record = Record::updateOrCreate([
            'city' => 'Омкс'
        ], [
            'city' => 'Омкс',
            'date' => '11.11.1111',
            'max' => '11',
            'min' => '1',
            'osadki' => '1',
        ]);

        dump($record);
    }
    public function main()
    {
        return view('main');
    }

}

