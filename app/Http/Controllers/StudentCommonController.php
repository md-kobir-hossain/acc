<?php

namespace App\Http\Controllers;

use App\Models\AdminMember;

class StudentCommonController extends Controller
{
    private function getAdminAndWingData($timePeriod)
    {
        $roles = [
            'president' => 'President',
            'vicePresident' => 'Vice President',
            'treasurer' => 'Treasurer',
            'generalSecretary' => 'General Secretary',
            'jointGeneralSecretary' => 'Joint General Secretary'
        ];

        $adminData = [];
        foreach ($roles as $key => $role) {
            $adminData[$key] = AdminMember::where('role', $role)
                ->where('timeperiod', $timePeriod)
                ->latest()
                ->first();
        }

        $wingData = app(AdminSubMemberController::class)
            ->getWingData($timePeriod);
$wingDataMapped = [
    // Organizing
    'OrganizingWingLeader' => $wingData['OrganizingWingLeader'] ?? null,
    'OrganizingWingMember' => $wingData['OrganizingWingMember'] ?? null,

    // PR
    'PRWingLeader' => $wingData['PublicRelationshipWingLeader'] ?? null,
    'PRWingMember' => $wingData['PublicRelationshipWingMember'] ?? null,

    // IT
    'ITWingLeader' => $wingData['ITWingLeader'] ?? null,
    'ITWingMember' => $wingData['ITWingMember'] ?? null,

    // R&D
    'RDWingLeader' => $wingData['R&DWingLeader'] ?? null,
    'RDWingMember' => $wingData['R&DWingMember'] ?? null,

    // Sports & Activities
    'SAWingLeader' => $wingData['Sports&ActivitiesWingLeader'] ?? null,
    'SAWingMember' => $wingData['Sports&ActivitiesWingMember'] ?? null,

    // Media & Outreach
    'MOWingLeader' => $wingData['Media&OutreachWingLeader'] ?? null,
    'MOWingMember' => $wingData['Media&OutreachWingMember'] ?? null,

    // Editorial
    'EditingWingLeader' => $wingData['EditorialWingLeader'] ?? null,
    'EditingWingMember' => $wingData['EditorialWingMember'] ?? null,
];

        return array_merge($adminData, $wingDataMapped);
    }

    // Page 1
    public function currentPanel($timePeriod)
    {
        return view(
            'student-current-panel',
            $this->getAdminAndWingData($timePeriod)
        );
    }

    // Page 2 (NEW PAGE)
    public function editCurrentPanel($timePeriod)
    {
        return view(
            'edit-student-panel',
            $this->getAdminAndWingData($timePeriod)

        );
    }

public function getTimePeriod()
{
    // Get latest timePeriod (can be null)
    $latestTimePeriod = AdminMember::latest('timeperiod')
        ->value('timeperiod');

    // If timePeriod exists, fetch data
    if ($latestTimePeriod) {
        $data = $this->getAdminAndWingData($latestTimePeriod);
    } else {
        // Empty fallback data to avoid Blade errors
        $data = [
            'adminData' => [],
            'wingDataMapped'  => [],
        ];
    }

    // Pass data + nullable timePeriod to Blade
    return view('admin-house', array_merge(
        $data,
        ['latestTimePeriod' => $latestTimePeriod] 
    ));
}



}
