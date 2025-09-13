@extends('layouts.app')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">
    <h1 class="text-2xl font-bold mb-4">Distress Alerts Dashboard</h1>

    <table class="min-w-full bg-white shadow-md rounded mb-6">
        <thead>
            <tr class="bg-gray-200 text-gray-700 text-left">
                <th class="py-3 px-4">User ID</th>
                <th class="py-3 px-4">Name</th>
                <th class="py-3 px-4">Location</th>
                <th class="py-3 px-4">Address</th>
                <th class="py-3 px-4">Assign</th>
                <th class="py-3 px-4">Status</th>
            </tr>
        </thead>
        <tbody>

            @foreach ($alerts as $alert)
            <tr class="border-b">
                <td class="py-2 px-4 text-blue-600 cursor-pointer" onclick="toggleDetails('{{ $alert->user->id }}')">
                    {{ $alert->user->userid }}
                </td>
                <td class="py-2 px-4">{{ $alert->user->surname }}  {{ $alert->user->firstname }}</td>
                <td class="py-2 px-4">{{ $alert->longitude }}, {{ $alert->latitude }}</td>
                <td class="py-2 px-4">{{ $alert->address }}</td>
                <td class="py-2 px-4">
                    @if ($alert->status === 'on_rescue')
                        <button onclick="showRescue('{{ $alert->id }}')" class="bg-green-700 text-white px-3 py-1 rounded">OnRescue</button>
                    @else
                        <div>
                            <select class="border p-1 rounded" onchange="assignOfficer('{{ $alert->id }}', this)">
                                <option value="">Assign Officer</option>
                                @foreach ($onDutyOfficers as $officer)
                                    <option value="{{ $officer->id }}">{{ $officer->name }}</option>
                                @endforeach
                            </select>
                            <ul id="assigned-{{ $alert->id }}" class="text-sm text-gray-600 mt-1"></ul>
                        </div>
                    @endif
                </td>
                <td class="py-2 px-4">
                    @if ($alert->status === 'on_rescue')
                        <span class="bg-red-600 text-white px-2 py-1 rounded">On Rescue Mission</span>
                    @else
                        <span class="text-gray-600">Pending</span>
                    @endif
                </td>
            </tr>

            {{-- Hidden Details --}}
            <tr id="details-{{ $alert->user->id }}" class="hidden bg-gray-100">
                <td colspan="5" class="p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>

                            <p><strong>Date of Birth:</strong> {{ $alert->user->dob }}</p>
                            <p><strong>Resident Address:</strong> {{ $alert->user->PersonalDetails->resident_address }}</p>
                            <p><strong>Home Address:</strong> {{ $alert->user->homes->home_address }}</p>
                            <p><strong>Phone:</strong> {{ $alert->user->phonenumber }}</p>

                            <div class="mt-2">

                                {{--  --}}
                                <strong>Contacts:</strong>

                                {{-- list of contacts --}}
                                <ul  class="list-disc list-inside" x-data="{ showPartner: false }">
                                    <li id="partnerDetails"><a href="#" class="text-blue-600"  @click.prevent="showPartner = !showPartner">Partner: </a></li>


                                    <table class="table-auto border-separate border border-lime-900 mt-2  rounded-xl shadow-lg p-1" x-show="showPartner" x-transition>
                                        <thead class="bg-cyan-200">
                                            <tr>
                                                <th class="border border-lime-900 px-4">
                                                    First name
                                                </th>
                                                <th class="border border-lime-900  px-4">
                                                    Othername
                                                </th>
                                                <th class="border border-lime-900 px-4">
                                                    Phone number
                                                </th>
                                            </tr>


                                        </thead>
                                        <tbody>
                                              @foreach($alert->user->partners as $partner)
                                            <tr>
                                                <td class="border border-lime-900">
                                                    {{ $partner->firstname}}
                                                </td>
                                                <td class="border border-lime-900">
                                                   {{ $partner->othernames}}
                                                </td>

                                                <td class="border border-lime-900">
                                                     {{ $partner->phonenumber}}
                                                </td>
                                            </tr>

                                            @endforeach

                                        </tbody>
                                    </table>
                                </ul>

                                <ul class="list-disc list-inside" x-data="{ showParents: false }">

                        {{-- parents list --}}
                                    <li><a href="#" class="text-blue-600" @click.prevent="showParents = !showParents">Parents</a></li>
                                     <table class="table-auto border-separate border border-lime-900 mt-2  rounded-xl shadow-lg p-1" x-show="showParents" x-transition>
                                        <thead class="bg-cyan-200">
                                            <tr>
                                                <th class="border border-lime-900 px-4">
                                                    First name
                                                </th>
                                                <th class="border border-lime-900  px-4">
                                                    Othername
                                                </th>
                                                <th class="border border-lime-900 px-4">
                                                    Phone number
                                                </th>
                                            </tr>


                                        </thead>
                                        <tbody>
                                              @foreach($alert->user->parents as $parent)
                                            <tr>
                                                <td class="border border-lime-900">
                                                    {{ $parent->firstname}}
                                                </td>
                                                <td class="border border-lime-900">
                                                   {{ $parent->othernames}}
                                                </td>

                                                <td class="border border-lime-900">
                                                     {{ $parent->phonenumber}}
                                                </td>
                                            </tr>

                                            @endforeach

                                        </tbody>
                                    </table>

                                </ul>

                                {{-- Children Details --}}
                                <ul class="list-disc list-inside" x-data="{ showChildren: false }">
                                    <li><a href="#" class="text-blue-600" @click.prevent="showChildren = !showChildren">Children</a></li>

                                    <table class="table-auto border-separate border border-lime-900 mt-2  rounded-xl shadow-lg p-1" x-show="showChildren" x-transition>
                                        <thead class="bg-cyan-200">
                                            <tr>
                                                <th class="border border-lime-900 px-4">
                                                    First name
                                                </th>
                                                <th class="border border-lime-900  px-4">
                                                    Othername
                                                </th>
                                                <th class="border border-lime-900 px-4">
                                                    Phone number
                                                </th>
                                            </tr>


                                        </thead>
                                        <tbody>
                                              @foreach($alert->user->children as $child)
                                            <tr>
                                                <td class="border border-lime-900">
                                                    {{ $child->firstname}}
                                                </td>
                                                <td class="border border-lime-900">
                                                   {{ $child->othernames}}
                                                </td>

                                                <td class="border border-lime-900">
                                                     {{ $child->phonenumber}}
                                                </td>
                                            </tr>

                                            @endforeach

                                        </tbody>
                                    </table>
                                </ul>
                                <ul class="list-disc list-inside" x-data="{showSiblings: false}">
                                    <li><a href="#" class="text-blue-600" @click.prevent="showSiblings = !showSiblings">Siblings</a></li>

                                    <table class="table-auto border-separate border border-lime-900 mt-2  rounded-xl shadow-lg p-1" x-show="showSiblings" x-transition>
                                        <thead class="bg-cyan-200">
                                            <tr>
                                                <th class="border border-lime-900 px-4">
                                                    First name
                                                </th>
                                                <th class="border border-lime-900  px-4">
                                                    Othername
                                                </th>
                                                <th class="border border-lime-900 px-4">
                                                    Phone number
                                                </th>
                                            </tr>


                                        </thead>
                                        <tbody>
                                              @foreach($alert->user->siblings as $sibling)
                                            <tr>
                                                <td class="border border-lime-900">
                                                    {{ $sibling->firstname}}
                                                </td>
                                                <td class="border border-lime-900">
                                                   {{ $sibling->othernames}}
                                                </td>

                                                <td class="border border-lime-900">
                                                     {{ $sibling->phonenumber}}
                                                </td>
                                            </tr>

                                            @endforeach

                                        </tbody>
                                    </table>
                                </ul>
                            </div>
                        </div>

                        <div>
                            <img src="{{ asset('storage/photos/'.$alert->user->personalDetails->pix) }}" alt="Photo" class="w-48 h-48 object-cover rounded-full mb-4">
                            <h4 class="font-semibold">In Distress Contacts</h4>
                            <ul class="list-disc list-inside">
                                <table class="table-auto border-separate border border-lime-900 mt-2  rounded-xl shadow-lg p-1">
                                    <thead class="bg-cyan-200">
                                        <th class="border border-lime-900 px-4">
                                            Name
                                        </th>
                                        <th class="border border-lime-900 px-4">
                                            Relationship
                                        </th>
                                    </thead>
                                    <tbody>
 @foreach ($alert->user->inDistressContacts as $contact)
 <tr>

    <td class="border border-lime-900 px-4">
        {{ $contact->relation->firstname}} {{ $contact->relation->othernames}}
    </td>
    <td class="border border-lime-900 px-4">
{{ ucfirst($contact->relation_type) }}
    </td>

 </tr>

                                @endforeach
                                    </tbody>
                                </table>

                            </ul>
                        </div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
function toggleDetails(userId) {
    const detailsRow = document.getElementById('details-' + userId);
    detailsRow.classList.toggle('hidden');
}

function assignOfficer(alertId, select) {
    const officerId = select.value;
    if (!officerId) return;

    const name = select.options[select.selectedIndex].text;
    const assignedList = document.getElementById('assigned-' + alertId);

    const li = document.createElement('li');
    li.textContent = name;
    assignedList.appendChild(li);

    // TODO: Send this to backend (assign officer to rescue mission)
    // Example: use fetch('/assign-officer', {...})
    console.log(`Assigned officer ${officerId} to alert ${alertId}`);
}

function showRescue(alertId) {
    // TODO: Open modal or section showing assigned officers
    alert("Show assigned officers for Alert #" + alertId);
}
</script>
@endsection
