<div>
   @if ($errors->any())
       <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
          </ul>
       </div>
   @endif

        <form action="{{ $action }}" class="card" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($product)
            @method('PUT')
            @endif

            {{-- card header --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">
                    {{ $product ? 'Edit' : 'Create'}} Product
                </h4>
                <div>
                    <a href="{{ route('data-product.index') }}" class="btn btn-outline-dark">back</a>
                    <button type="submit" class="btn btn-dark">
                        <i class="ti ti-device-floppy"></i>
                        Save
                    </button>
                </div>
            </div>

            {{-- card body --}}
            <div class="card-body">
                <div class="row">
                    {{-- upload gambar --}}
                    <div class="col-3">
                        <div class="card">
                            <div class="card-body d-flex justify-content-center align-items-center" id="image-preview" style="height: 300px">
                                @if (isset($product) && $product->image)
                                    <img src="{{ $product->image }}" alt="{{ $product->product_name }}" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </div>
                        </div>
                        <div class="mt-2">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" name="image" id="image" class="form-control">
                        </div>
                    </div>
                    {{-- input data product --}}
                    <div class="col-9"></div>
                </div>
            </div>
       </form>

</div>

@push('js')
    <script>
        $docment.ready(function() {
            $("#image").on("change", function () {
                const file = this.files[0];
                if (!file) return;

                const img = document.createElement("img");
                img.src = URL.createObjectURL(file);
                img.ClassName = "img-fluid rounded";
                img.style.maxHeight = "100%";
                img.style.objectFit = "contain";

                $("#image-preview").html(img);
            });
        });
    </script>
@endpush
