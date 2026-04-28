@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">

        <div class="col-md-12">
            <div class="iq-card">
                <div class="iq-card-header">
                    <h4 class="card-title">Ajouter un Shop</h4>
                </div>

                <div class="iq-card-body">

                    <form action="{{ route('particulier.shops.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <!-- ================= LEFT : FORM ================= -->
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label>Nom du salon</label>
                                    <input type="text" name="nom_salon" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Téléphone</label>
                                    <input type="text" name="telephone" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Ice</label>
                                    <input type="text" name="ice" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Site web</label>
                                    <input type="text" name="site_web" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Adresse</label>
                                    <input type="text" name="adresse" class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Gender:</label>
                                    <select class="form-control" name="gender">
                                        <option value="">-- Choisir --</option>
                                        <option value="MALE">Homme</option>
                                        <option value="FEMALE">Femme</option>
                                        <option value="MIXTE">Mixte</option>
                                    </select>
                                </div>

                                <!-- Upload -->
                                <div class="form-group">
                                     <label>Photos</label>
                                     <div class="img-extension mb-2">
                                        <div class="d-inline-block align-items-center">
                                            <span>Only</span>
                                            <a href="#">.jpg</a>
                                            <a href="#">.png</a>
                                            <a href="#">.jpeg</a>
                                            <span>allowed</span>
                                        </div>
                                    </div>
                                    <div class="add-img-user profile-img-edit">
                                        {{-- <img class="profile-pic img-fluid" src="{{ asset('images/user/11.png') }}" alt="profile-pic"> --}}
                                        <div class="p-image">
                                            <a href="javascript:void();" class="upload-button btn iq-bg-primary">File Upload</a>
                                            <input class="file-upload" id="photoInput" class="form-control" name="photos[]" multiple type="file" accept="image/*"">
                                        </div>
                                    </div>

                                    {{-- <div class="img-extension">
                                        <div class="d-inline-block align-items-center">
                                            <span>Only</span>
                                            <a href="#">.jpg</a>
                                            <a href="#">.png</a>
                                            <a href="#">.jpeg</a>
                                            <span>allowed</span>
                                        </div>
                                    </div> --}}
                                </div>

                            </div>

                            <!-- ================= RIGHT : PREVIEW ================= -->
                            <div class="col-md-6">
                                <h5>Images du shop sélectionnées</h5>
                                <div id="preview" class="row"></div>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Enregistrer</button>
                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<!-- ================= JS ================= -->
<script>
document.getElementById('photoInput').addEventListener('change', function(e) {

    let preview = document.getElementById('preview');
    preview.innerHTML = "";

    Array.from(e.target.files).forEach((file, index) => {

        let reader = new FileReader();

        reader.onload = function(e) {

            let col = document.createElement('div');
            col.classList.add('col-md-4');

            col.innerHTML = `
                <div class="card mt-2 p-2 text-center shadow-sm">

                    <img src="${e.target.result}"
                         class="img-fluid mb-2"
                         style="height:150px; object-fit:cover; border-radius:10px;">

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="is_profile" value="${index}">
                        <label class="form-check-label">
                            Photo principale
                        </label>
                    </div>

                </div>
            `;

            preview.appendChild(col);
        };

        reader.readAsDataURL(file);
    });

});
</script>

@endsection
