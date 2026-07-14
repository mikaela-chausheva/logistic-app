@include('partials.navbar')
<div class="card-body" style="padding-left:50px;">
        <h5 class="card-title">Soft reminder</h5>
        <p class="card-text">"Please require a personal document before creating the package :)"</p>
 </div>
<div style="padding-left:50px;padding-right:50px;padding-bottom:50px;">
    <div class="card">
    <div class="card-header">
        Create Package
    </div>
    <div class="card-body">
        <form action="{{ route('create')}}" method="POST">
            @csrf
            <div class="card-header">
                Sender Information
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                <label for="sender_first_name">Sender First Name</label>
                <input type="text" class="form-control" name="sender_first_name"  placeholder="Sender First Name">
                </div>
                <div class="form-group col-md-6">
                <label for="sender_last_name">Sender Last Name</label>
                <input type="text" class="form-control" name="sender_last_name" placeholder="Password">
                </div>
            </div>
            <div class="form-group">
                <label for="sender_phone_number">Sender Phone Number</label>
                <input type="text" class="form-control" name="sender_phone_number" placeholder="1234 Main St">
            </div>
            <div class="form-group col-md-4">
                <label for="received_in">Received in Office</label>
                <select class="form-control" name="received_in">
                    <option selected>Choose...</option>
                    <option>Plovdiv, Sava Mutkurov 89</option>
                    <option>Kardzhali</option>
                </select>
                </div>
            <div class="card-header">
                Receipent Information
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                <label for="receipent_first_name">Receipent First Name</label>
                <input type="text" class="form-control" name="receipent_first_name" placeholder="Email">
                </div>
                <div class="form-group col-md-6">
                <label for="receipent_last_name">Receipent Last Name</label>
                <input type="text" class="form-control" name="receipent_last_name" placeholder="Password">
                </div>
            </div>
            <div class="form-group">
                <label for="receipent_phone_number">Receipent Phone Number</label>
                <input type="text" class="form-control" name="receipent_phone_number" placeholder="1234 Main St">
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                <label for="delivery_address">Delivery address</label>
                <input type="text" class="form-control" name="delivery_address" placeholder="Apartment, studio, or floor">
            </div>
                <div class="form-group col-md-2">
                <label for="zip_code">Zip</label>
                <input type="text" class="form-control" name="zip_code">
                </div>
            </div>
            <div class="form-group">
                <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_office_delivery_address">
                <label class="form-check-label" for="is_office_delivery_address">
                    Is Office the delivery address
                </label>
                </div>
            </div>
            <div class="card-header">
                Package Info
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                <label for="type_package">Type Package</label>
                <input type="text" class="form-control" name="type_package" placeholder="Apartment, studio, or floor">
            </div>
                <div class="form-group col-md-2">
                <label for="price_package">Price package</label>
                <input type="number" min="0.00" max="10000.00" step="0.01" class="form-control" name="price_package">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Create</button>
        </form>
    </div>
    </div>
</div>
