<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(): View
    {
        $countries = Country::query()->withCount('films')->orderBy('name')->paginate(15);

        return view('admin.countries.index', compact('countries'));
    }

    public function create(): View
    {
        return view('admin.countries.form', ['country' => new Country()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:50']]);
        Country::create($data);

        return to_route('admin.countries.index')->with('status', 'Страна добавлена.');
    }

    public function edit(Country $country): View
    {
        return view('admin.countries.form', compact('country'));
    }

    public function update(Request $request, Country $country): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:50']]);
        $country->update($data);

        return to_route('admin.countries.index')->with('status', 'Страна обновлена.');
    }

    public function destroy(Country $country): RedirectResponse
    {
        if ($country->films()->withTrashed()->exists()) {
            return back()->withErrors(['country' => 'Нельзя удалить страну, пока к ней привязаны фильмы.']);
        }

        $country->delete();

        return to_route('admin.countries.index')->with('status', 'Страна удалена.');
    }
}
