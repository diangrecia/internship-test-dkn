<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TabunganController extends Controller
{
    private $defaultFile = 'data/tabungan.txt';

    private function parseFile($filePath)
    {
        if (!Storage::exists($filePath)) {
            return [[], []];
        }

        $content = trim(Storage::get($filePath));
        if ($content === '') {
            return [[], []];
        }

        $lines = preg_split('/\r\n|\r|\n/', $content);
        $rows  = array_map(fn($line) => array_map('trim', explode('|', $line)), $lines);

        $headers = $rows[0] ?? [];
        $data = array_slice($rows, 1);

        return [$headers, $data];
    }

    public function uploadForm()
    {
        return view('upload');
    }

    public function uploadFile(Request $request)
    {
        $request->validate([
            'txtfile' => 'required|mimes:txt'
        ]);

        $path = $request->file('txtfile')->storeAs(
            'uploads',
            $request->file('txtfile')->getClientOriginalName()
        );

        session(['selected_file' => $path]);

        return redirect()->route('read');
    }

    public function read()
    {
        $file = session('selected_file', $this->defaultFile);
        [$headers, $data] = $this->parseFile($file);

        return view('read', compact('headers', 'data', 'file'));
    }

    public function edit()
    {
        $file = session('selected_file', $this->defaultFile);
        [$headers, $data] = $this->parseFile($file);

        return view('edit', compact('headers', 'data', 'file'));
    }

    public function update(Request $request)
    {
        $file = session('selected_file', $this->defaultFile);
        $header = $request->header ?? [];
        $data = $request->data ?? [];

        $content = implode('|', $header) . "\n";
        foreach ($data as $row) {
            $content .= implode('|', $row) . "\n";
        }

        Storage::put($file, trim($content));

        return redirect()->route('read')->with('success', 'Data berhasil disimpan!');
    }

    public function resetFile()
    {
        session()->forget('selected_file');
        return redirect()->route('read');
    }
}
