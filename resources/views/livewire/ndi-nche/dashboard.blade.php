
<div>
   <div>
    <h1 class="text-2xl font-bold mb-4 text-black font-mono">Security Dashboard</h1>


    @if (session('login_message'))
    <div class="bg-green-200 text-green-800 p-4 rounded mb-4">
        {{ session('login_message') }}
    </div>
    @endif

    {{-- <div id="map" style="height: 600px;"></div> --}}
    <div>
        <table class="table-auto">
            <thead>
<th></th>
<th>First Name </th>
<th>SurName </th>
<th>Next of Kin </th>
<th>Location </th>
            </thead>
            <tbody>
        @if($locations->count()>0)
        @foreach($locations as $location)
        <tr>
            <td></td>
            <td>{{ $location->user->firstname }}</td>
            <td>{{ $location->user->surname }}</td>
            <td><a href="">{{ $location->user->nextOfKin }}</a></td>
            <td>{{ $location }}</td>
        </tr>
        @endforeach
        @else
        <tr>
            <td>
        No notification yet
    </td>
    </tr>
        @endif
    </tbody>
    </table>


    </div>

    <script>
        document.addEventListener('livewire:load', function () {
            const map = L.map('map').setView([9.0820, 8.6753], 6); // Center on Nigeria

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            const locations = @json($locations);

            locations.forEach(loc => {
                if (loc.latitude && loc.longitude) {
                    const marker = L.marker([loc.latitude, loc.longitude]).addTo(map);
                    marker.bindPopup(`<strong>${loc.user.name}</strong><br>${loc.created_at}`);
                }
            });
        });
    </script>
</div>

</div>

