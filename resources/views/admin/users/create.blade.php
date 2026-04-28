@extends('layouts.app')

@section('content')
<form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div class="container-fluid">
   <div class="row">

      <!-- LEFT -->
      <div class="col-lg-3">
         <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
               <div class="iq-header-title">
                  <h4 class="card-title">Add New User</h4>
               </div>
            </div>
            <div class="iq-card-body">

               <div class="form-group">
                  <div class="add-img-user profile-img-edit">
                     <img class="profile-pic img-fluid" src="{{ asset('images/user/11.png') }}" alt="profile-pic">
                     <div class="p-image">
                        <a href="javascript:void();" class="upload-button btn iq-bg-primary">File Upload</a>
                        <input class="file-upload" name="photo_profil" type="file" accept="image/*">
                     </div>
                  </div>

                  <div class="img-extension mt-3">
                     <div class="d-inline-block align-items-center">
                        <span>Only</span>
                        <a href="#">.jpg</a>
                        <a href="#">.png</a>
                        <a href="#">.jpeg</a>
                        <span>allowed</span>
                     </div>
                  </div>
               </div>

               <div class="form-group">
                  <label>Role:</label>
                  <select class="form-control" name="role_id">
                     <option selected disabled>Séléctionnez le Role</option>
                     @foreach ($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->nom_role }}</option>
                     @endforeach
                  </select>
               </div>

               <div class="form-group">
                  <label>Facebook Url:</label>
                  <input type="text" class="form-control" name="facebook" placeholder="Facebook Url">
               </div>

               <div class="form-group">
                  <label>Twitter Url:</label>
                  <input type="text" class="form-control" name="twitter" placeholder="Twitter Url">
               </div>

               <div class="form-group">
                  <label>Instagram Url:</label>
                  <input type="text" class="form-control" name="instagram" placeholder="Instagram Url">
               </div>

               <div class="form-group">
                  <label>Linkedin Url:</label>
                  <input type="text" class="form-control" name="linkedin" placeholder="Linkedin Url">
               </div>

            </div>
         </div>
      </div>

      <!-- RIGHT -->
      <div class="col-lg-9">
         <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
               <div class="iq-header-title">
                  <h4 class="card-title">Information d'utilisateur</h4>
               </div>
            </div>

            <div class="iq-card-body">
               <div class="new-user-info">

                  <div class="row">
                     <div class="form-group col-md-6">
                        <label>Votre nom:</label>
                        <input type="text" class="form-control" name="nom" placeholder="Votre nom">
                     </div>

                     <div class="form-group col-md-6">
                        <label>Prenom:</label>
                        <input type="text" class="form-control" name="prenom" placeholder="Votre Prenom">
                     </div>

                     <div class="form-group col-sm-12">
                        <label>Pays:</label>
                          <select class="form-control" name="pays_id">
                            <option selected disabled>Séléctionnez le Pays</option>
                            @foreach ($pays as $pay)
                                <option value="{{ $pay->id }}">{{ $pay->nom_pays }}</option>
                            @endforeach
                        </select>
                     </div>
                      {{-- <div class="form-group col-sm-12">
                        <label>Region:</label>
                          <select class="form-control" name="pays_id">
                            <option selected disabled>Séléctionnez le Pays</option>
                            @foreach ($pays as $pay)
                                <option value="{{ $pay->id }}">{{ $pay->nom_pays }}</option>
                            @endforeach
                        </select>
                     </div> --}}
                      {{-- <div class="form-group col-sm-12">
                        <label>Region:</label>
                          <select class="form-control" name="pays_id">
                            <option selected disabled>Séléctionnez le Pays</option>
                            @foreach ($pays as $pay)
                                <option value="{{ $pay->id }}">{{ $pay->nom_pays }}</option>
                            @endforeach
                        </select>
                     </div> --}}

                     <div class="form-group col-md-6">
                        <label>Mobile Number:</label>
                        <input type="text" class="form-control" name="telephone" placeholder="Telephone">
                     </div>

                     <div class="form-group col-md-6">
                        <label>Alternate Contact:</label>
                        <input type="text" class="form-control" name="alt_contact" placeholder="Alternate Contact">
                     </div>

                     <div class="form-group col-md-6">
                        <label>Email:</label>
                        <input type="email" class="form-control" name="email" placeholder="Email">
                     </div>

                     <div class="form-group col-md-6">
                        <label>Pin Code:</label>
                        <input type="text" class="form-control" name="code_postal" placeholder="Pin Code">
                     </div>

                     <div class="form-group col-md-12">
                        <label>Town/City:</label>
                        <input type="text" class="form-control" name="city" placeholder="Town/City">
                     </div>
                  </div>

                  <hr>
                  <h5 class="mb-3">Security</h5>

                  <div class="row">
                     <div class="form-group col-md-12">
                        <label>User Name:</label>
                        <input type="text" class="form-control" name="username" placeholder="User Name">
                     </div>

                     <div class="form-group col-md-6">
                        <label>Password:</label>
                        <input type="password" class="form-control" name="password" placeholder="Password">
                     </div>

                     <div class="form-group col-md-6">
                        <label>Repeat Password:</label>
                        <input type="password" class="form-control" name="password_confirmation" placeholder="Repeat Password">
                     </div>
                  </div>

                  <div class="checkbox">
                     <label>
                        <input class="mr-2" type="checkbox" name="two_factor">Enable Two-Factor-Authentication
                     </label>
                  </div>

                  <button type="submit" class="btn btn-primary">Add New User</button>

               </div>
            </div>
         </div>
      </div>

   </div>
</div>

</form>
@endsection





{{-- @extends('layouts.app')
@section('content')
      <div class="container-fluid">
         <div class="row">
            <div class="col-lg-3">
                  <div class="iq-card">
                     <div class="iq-card-header d-flex justify-content-between">
                        <div class="iq-header-title">
                           <h4 class="card-title">Add New User</h4>
                        </div>
                     </div>
                     <div class="iq-card-body">
                        <form>
                           <div class="form-group">
                              <div class="add-img-user profile-img-edit">
                                 <img class="profile-pic img-fluid" src="{{ asset('images/user/11.png') }}" alt="profile-pic">
                                 <div class="p-image">
                                   <a href="javascript:void();" class="upload-button btn iq-bg-primary">File Upload</a>
                                   <input class="file-upload"  id="profile_photo" name="profile_photo"  type="file" accept="image/*">
                                </div>
                              </div>
                             <div class="img-extension mt-3">
                                <div class="d-inline-block align-items-center">
                                    <span>Only</span>
                                   <a href="javascript:void();">.jpg</a>
                                   <a href="javascript:void();">.png</a>
                                   <a href="javascript:void();">.jpeg</a>
                                   <span>allowed</span>
                                </div>
                             </div>
                           </div>
                           <div class="form-group">
                              <label> Role:</label>

                                <select class="form-control" id="role_id" name="role_id">
                                    <option selected>Séléctionnez le Role</option>
                                     @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{$role->nom_role}}</option>
                                     @endforeach
                                </select>


                           </div>
                           <div class="form-group">
                              <label for="furl">Facebook Url:</label>
                              <input type="text" class="form-control" id="furl" placeholder="Facebook Url">
                           </div>
                           <div class="form-group">
                              <label for="turl">Twitter Url:</label>
                              <input type="text" class="form-control" id="turl" placeholder="Twitter Url">
                           </div>
                           <div class="form-group">
                              <label for="instaurl">Instagram Url:</label>
                              <input type="text" class="form-control" id="instaurl" placeholder="Instagram Url">
                           </div>
                           <div class="form-group">
                              <label for="lurl">Linkedin Url:</label>
                              <input type="text" class="form-control" id="lurl" placeholder="Linkedin Url">
                           </div>
                        </form>
                     </div>
                  </div>
            </div>
            <div class="col-lg-9">
                  <div class="iq-card">
                     <div class="iq-card-header d-flex justify-content-between">
                        <div class="iq-header-title">
                           <h4 class="card-title">Information d'utilisateur</h4>
                        </div>
                     </div>
                     <div class="iq-card-body">
                        <div class="new-user-info">
                           <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                              <div class="row">
                                 <div class="form-group col-md-6">
                                    <label for="fname">Votre nom:</label>
                                    <input type="text" class="form-control" id="nom" name="nom" placeholder="Votre nom">
                                 </div>
                                 <div class="form-group col-md-6">
                                    <label for="lname">Prenom</label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" placeholder="Votre Prenom">
                                 </div>


                                 <div class="form-group col-sm-12">
                                    <label>Region:</label>
                                    <select class="form-control" id="selectcountry">
                                       <option>Select Country</option>
                                       <option>Caneda</option>
                                       <option>Noida</option>
                                       <option >USA</option>
                                       <option>India</option>
                                       <option>Africa</option>
                                    </select>
                                 </div>
                                 <div class="form-group col-md-6">
                                    <label for="telephone">Mobile Number:</label>
                                    <input type="text" class="form-control" id="telephone" name="telephone" placeholder="Telephone">
                                 </div>
                                 <div class="form-group col-md-6">
                                    <label for="altconno">Alternate Contact:</label>
                                    <input type="text" class="form-control" id="altconno" placeholder="Alternate Contact">
                                 </div>
                                 <div class="form-group col-md-6">
                                    <label for="email">Email:</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email">
                                 </div>
                                 <div class="form-group col-md-6">
                                    <label for="code_postal">Pin Code:</label>
                                    <input type="text" class="form-control" id="code_postal" placeholder="Pin Code">
                                 </div>
                                 <div class="form-group col-md-12">
                                    <label for="city">Town/City:</label>
                                    <input type="text" class="form-control" id="city" placeholder="Town/City">
                                 </div>
                              </div>
                              <hr>
                              <h5 class="mb-3">Security</h5>
                              <div class="row">
                                 <div class="form-group col-md-12">
                                    <label for="uname">User Name:</label>
                                    <input type="text" class="form-control" id="uname" placeholder="User Name">
                                 </div>
                                 <div class="form-group col-md-6">
                                    <label for="pass">Password:</label>
                                    <input type="password" class="form-control" id="pass" placeholder="Password">
                                 </div>
                                 <div class="form-group col-md-6">
                                    <label for="rpass">Repeat Password:</label>
                                    <input type="password" class="form-control" id="rpass" placeholder="Repeat Password ">
                                 </div>
                              </div>
                              <div class="checkbox">
                                 <label><input class="mr-2" type="checkbox">Enable Two-Factor-Authentication</label>
                              </div>
                              <button type="submit" class="btn btn-primary">Add New User</button>
                           </form>
                        </div>
                     </div>
                  </div>
            </div>
         </div>
      </div>
@endsection --}}
