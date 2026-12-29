@extends('master')

@section('title')
Contact Page
@endsection

@section('body')
    <section class="py-5 bg-info-subtle">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            Student Registration Form
                        </div>
                        <div class="card-body">
                            <form action="{{ route('make.full.name') }}" method="POST">
                                <div class="row mb-3">
                                    <label class="col-sm-3">Full Name</label>
                                    <div class="col-sm-9">
                                        <input type="text" class="form-control" name="full_name"/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3">Email Address</label>
                                    <div class="col-sm-9">
                                        <input type="email" class="form-control" name="email"/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3">Mobile Number</label>
                                    <div class="col-sm-9">
                                        <input type="number" class="form-control" name="mobile"/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3">Address</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" name="address"></textarea>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3">Gender</label>
                                    <div class="col-sm-9">
                                        <label><input type="radio" class="form-check-input" name="gender" value="male"/> Male</label>
                                        <label><input type="radio" class="form-check-input" name="gender" value="female"/> Female</label>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3">District Name</label>
                                    <div class="col-sm-9">
                                        <select class="form-select" name="district">
                                            <option value="">--Select District--</option>
                                            <option value="Dhaka">Dhaka</option>
                                            <option value="Chattogram">Chattogram</option>
                                            <option value="Khulna">Khulna</option>
                                            <option value="Barishal">Barishal</option>
                                            <option value="Sylhet">Sylhet</option>
                                            <option value="Rajshahi">Rajshahi</option>
                                            <option value="Rangpur">Rangpur</option>
                                            <option value="Mymensingh">Mymensingh</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3">Image</label>
                                    <div class="col-sm-9">
                                        <input type="file" class="form-control" name="image"/>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label class="col-sm-3"></label>
                                    <div class="col-sm-9">
                                        <input type="submit" class="btn btn-success" value="Register Now"/>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection