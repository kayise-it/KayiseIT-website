<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Concerns\RequiresStaffPermission;
use App\Http\Controllers\Controller;
use App\Models\ContractDefault;
use App\Services\Hr\ContractWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContractDefaultController extends Controller
{
    use RequiresStaffPermission;

    public function __construct(protected ContractWorkflow $workflow)
    {
        $this->requireStaffPermission(['contracts.manage']);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pay_day' => 'required|integer|min:0|max:28',
            'hours_per_week' => 'required|numeric|min:1|max:45',
            'work_hours' => 'required|string|max:255',
            'work_location' => 'required|string|max:255',
            'annual_leave_days' => 'required|integer|min:15|max:40',
            'probation_months' => 'required|integer|min:0|max:'.(int) config('labour_law.probation_months_max', 6),
        ]);
        if ($validator->fails()) {
            return redirect()->route('admin.dashboard.staff')
                ->withErrors($validator)
                ->withInput()
                ->with('contract_defaults_open', true);
        }

        $data = $validator->validated();

        $defaults = ContractDefault::current();
        $defaults->fill($data)->save();

        $updated = $this->workflow->applyCommonTerms($defaults, $request->user());
        $message = 'Contract settings saved. Drafts use this pay day the next time they are previewed or sent.';
        if ($updated > 0) {
            $message .= ' '.$updated.' '.($updated === 1 ? 'draft was' : 'drafts were').' updated with the new hours, place of work and leave.';
        }
        $message .= ' Sent and signed contracts were left as issued.';

        return redirect()->route('admin.dashboard.staff')->with('success', $message);
    }
}
