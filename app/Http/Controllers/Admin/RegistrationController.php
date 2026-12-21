<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $registrations = Registration::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    foreach (['full_name', 'email', 'phone', 'organization', 'position'] as $column) {
                        $subQuery->orWhere($column, 'like', '%' . addcslashes($search, '%_\\') . '%');
                    }
                });
            })
            ->latest()->paginate(15)->withQueryString();

        return view('admin.registrations.index', compact('registrations', 'search'));
    }

    public function show(Registration $registration): View
    {
        return view('admin.registrations.show', compact('registration'));
    }

    public function edit(Registration $registration): View
    {
        return view('admin.registrations.edit', compact('registration'));
    }

    public function update(Request $request, Registration $registration): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'min:2', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+() .-]+$/'],
            'email' => ['required', 'email:rfc', 'max:190', 'unique:registrations,email,' . $registration->id],
            'organization' => ['required', 'string', 'min:2', 'max:180'],
            'position' => ['required', 'string', 'min:2', 'max:120'],
        ]);
        $data['email'] = Str::lower(trim($data['email']));
        $registration->update($data);

        return redirect()->route('admin.registrations.show', $registration)->with('success', 'Registration updated successfully.');
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();
        return redirect()->route('admin.registrations.index')->with('success', 'Registration deleted successfully.');
    }

    public function export(): StreamedResponse
    {
        $filename = 'event-registrations-' . now()->format('Y-m-d-His') . '.csv';
        return response()->streamDownload(function () {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Full Name', 'Phone Number', 'Email Address', 'Organization', 'Position', 'Registered At']);
            Registration::query()->orderBy('id')->chunk(500, function ($rows) use ($output) {
                foreach ($rows as $row) {
                    fputcsv($output, [
                        $this->safeCsvCell($row->full_name), $this->safeCsvCell($row->phone),
                        $this->safeCsvCell($row->email), $this->safeCsvCell($row->organization),
                        $this->safeCsvCell($row->position), $row->created_at?->toDateTimeString(),
                    ]);
                }
            });
            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function safeCsvCell(string $value): string
    {
        return preg_match('/^[\s]*[=+\-@]/u', $value) ? "'" . $value : $value;
    }
}
