@include('partials.navbar')
<div class="row" style="padding-left:50px">
    <div class="card-body">
        <h5 class="card-title">Info about the package</h5>
        <p class="card-text">"Please feel free to call us if you .."</p>
    </div>
</div>
<div style="padding-left:50px">
    <div class="row">
        <div class="card" style="width: 60rem;">
            <div class="card-header">
                Package Info
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><b>Package Number :</b>  {{ $package->id }}</li>
                <li class="list-group-item"><b>Received in Office :</b>   {{ $package->received_in }}</li>
                <li class="list-group-item"><b>Deliver Address : </b>{{ $package->delivery_address }}</li>
                <li class="list-group-item"><b>Price Package : </b>{{ $package->price_package }}</li>
                <li class="list-group-item"><b>Logistic service fee : </b>{{ $package->price_logistic_service }}</li>
                <li class="list-group-item"><b>Need to collect : </b>{{ $package->price_logistic_service + $package->price_package }}</li>
            </ul>
        </div>
        <div class="button" style="padding-left:70px">
         <button type="button" class="btn btn-primary">{{ $currentStatus['name'] }}</button>
        </div>
        <div style="padding-left:20px">
            <h5 class="card-title">Description of current status of the package</h5>
            <p class="card-text">{{ $currentStatus['description'] }}</p>
        </div>
    </div>


    <div class="row">
        <div class="card" style="width: 30rem;">
        <div class="card-header">
            Sender Info
        </div>
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><b>Sender Name : </b>{{ $package->sender_first_name }} {{ $package->sender_last_name }}</li>
            <li class="list-group-item"><b>Sender Phone Number : </b>{{ $package->sender_phone_number }}</li>
        </ul>
        </div>
        <div class="card" style="width: 30rem;">
        <div class="card-header">
            Recipient Info
        </div>
        <ul class="list-group list-group-flush">
        <li class="list-group-item"><b>Recipient Name : </b>{{ $package->receipent_first_name }} {{ $package->receipent_last_name }}</li>
            <li class="list-group-item"><b>Recipient Phone Number : </b>{{ $package->receipent_phone_number }}</li>
        </ul>
        </div>
    </div>
</div>
