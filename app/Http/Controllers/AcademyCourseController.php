<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesViaLmis;
use Illuminate\Http\Request;

class AcademyCourseController extends Controller
{
    use ManagesViaLmis;

    public const ICON_KEYS = [
        'monitor',
        'drone_hex',
        'document',
        'bars',
        'shield',
        'plus',
    ];

    public function index()
    {
        return $this->lmisManagedView(
            'Academy — Training Courses',
            '/academy',
            'Academy course CRUD moved to LMIS. Use LMIS Academy to publish Training & Skills catalog cards.'
        );
    }

    public function create()
    {
        return $this->lmisManagedView('Add Academy Course', '/academy');
    }

    public function store(Request $request)
    {
        return $this->lmisManagedRedirect('Academy courses are managed in LMIS.');
    }

    public function edit(string $academy_course)
    {
        return $this->lmisManagedView('Edit Academy Course', '/academy');
    }

    public function update(Request $request, string $academy_course)
    {
        return $this->lmisManagedRedirect('Academy courses are managed in LMIS.');
    }

    public function destroy(string $academy_course)
    {
        return $this->lmisManagedRedirect('Academy courses are managed in LMIS.');
    }

    public function toggleFrontend(string $academy_course)
    {
        return response()->json([
            'success' => false,
            'message' => 'Academy courses are managed in LMIS.',
        ], 403);
    }
}
