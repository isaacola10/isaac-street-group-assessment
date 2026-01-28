<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use League\Csv\Reader;

class FileController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:csv,txt',
        ]);

        $csv = Reader::createFromPath($request->file('file')->getPathname(), 'r');
        $csv->setHeaderOffset(0);

        $results = [];

        foreach ($csv as $record) {
            $parsed = $this->parseName(trim($record['homeowner']));
            $results = array_merge($results, $parsed);
        }
        return response()->json($results);
    }

    private function parseName(string $name): array
    {
        $titles = ['Mr', 'Mrs', 'Miss', 'Ms', 'Mister', 'Dr', 'Prof'];

        $name = str_replace(['&', 'and'], ',', $name);
        $segments = array_map('trim', explode(',', $name));

        $results = [];

        foreach($segments as $segment)
        {
            $parts = preg_split('/\s+/', $segment);

            if(count($parts) < 2) {
                continue;
            }

            $title = in_array($parts[0], $titles) ? array_shift($parts) : null;
            if(!$title) continue;

            $lastName = array_pop($parts);
            $firstName = "";
            $initial = null;

            $parts = array_map(fn ($p) => rtrim($p, '.'), $parts);

            if(count($parts) === 1) {
                if(strlen($parts[0]) === 1) {
                    $initial = $parts[0];
                } else {
                    $firstName = $parts[0];
                }
            }
            if(count($parts) === 2) {
                $firstName = $parts[0];
                if (strlen($parts[1]) === 1) {
                    $initial = $parts[1];
                }
            }
            $results[] = [
                'title' => $title,
                'first_name' => $firstName,
                'initial' => $initial,
                'last_name' => $lastName
            ];
        }
        return $results;
    }
}
