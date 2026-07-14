@include('partials.navbar')
<div style="padding:30px;">

    <table class="table">
    <thead class="thead-dark">
        <tr>
        <th scope="col">ID Package</th>
        <th scope="col">Created Date</th>
        <th scope="col">Sender Name</th>
        <th scope="col">Recipient Name</th>
        <th scope="col">Status</th>
        <th scope="col">View More Buttons</th>
        </tr>
    </thead>
    <tbody>

        @foreach($result as $package)
        <tr>
        <th scope="row">{{ $package['id']}}</th>
        <td>{{ $package['created_at']}}</td>
        <td>{{ $package['sender_first_name']}} {{ $package['sender_last_name']}}</td>
        <td>{{ $package['receipent_first_name']}} {{ $package['receipent_last_name']}}</td>
        <td>{{ $package['status_name']}}</td>
        <td><a href="{{ URL::to('/edit/'.$package['id']) }}"
        class="btn btn-info" role="button">Edit</a>
        <a style="margin-left:20px;" href="{{ URL::to('/package/'.$package['id']) }}" class="btn btn-primary">Read More</a>
    </td>
        </tr>
        @endforeach
    </tbody>
    </table>
</div>
