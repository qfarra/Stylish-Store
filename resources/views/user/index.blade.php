@extends('layouts.app')
@section('content')
<main class="pt-90">
    <div class="pb-4 mb-4"></div>
    <section class="container my-account">
      <h2 class="page-title">My Account</h2>
      <div class="row">
        <div class="col-lg-3">
          @include('user.account-nav')
        </div>
        <div class="col-lg-9">
          <div class="page-content my-account__dashboard">
           <h2> <p>Hello <strong>User</strong></p> </h2>
          </div>
        </div>
      </div>
    </section>
  </main>
@endsection
