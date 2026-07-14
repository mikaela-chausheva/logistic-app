@include('partials.navbar')
<div style="padding:30px;">
    <table class="table">
    <thead class="thead-dark">
        <tr>
        <th scope="col">ID Package</th>
        <th scope="col">Created Date</th>
        <th scope="col">Recipient Name</th>
        <th scope="col">Recipient Phone number</th>
        <th scope="col">Status of package</th>
        <th scope="col">View More Buttons</th>
        </tr>
    </thead>
    <tbody>

        @foreach($package as $package)
        <tr>
        <th scope="row">{{ $package['id'] }}</th>
        <td>{{ $package['created_at']}}</td>
        <td>{{ $package['receipent_first_name'] }}</td>
        <td>{{ $package['receipent_phone_number']}}</td>
        <td>{{ $package['status_name']}}</td>
        <td>
        <a style="margin-left:20px;" href="{{ URL::to('/package/'. $package['id']) }}" class="btn btn-primary">Details</a>
        </td>
        </tr>
        @endforeach
    </tbody>
    </table>
</div>
