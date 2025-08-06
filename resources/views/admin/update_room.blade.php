<!DOCTYPE html>
<html>
  <head> 
    <base href="/publuc">
    @include('admin.css')

    <style type="text/css">

    label
    {
        display: inline-block;
        width: 200px;

    }

    .div_deg
    {
        padding: 30px;
    }

    
    .div_center
    {
        text-align: center;    
        padding-top: 40px;
    }
    </style>

  </head>
  <body>
    <!-- Header-->
    @include('admin.header')

    
      <!-- Sidebar Navigation-->
      @include('admin.sidebar')
      <!-- Sidebar Navigation end-->

      <!-- Body section-->
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">


            <div class="div_center">

                <h1 style="font-size: 30px; font-weight: bold;">Add Rooms</h1>

                <form action="{{url('edit_room',$data->id)}}" method="Post" enctype="multipart/form-data">

                    @csrf

                    <div class="div_deg">
                        <label>Room Title</label>
                        <input type="text" name="title" value="{{ $data->room_title  }}">
                    </div>

                    <div class="div_deg">
                        <label>Description</label>
                        <textarea name="description">{{ $data->description  }}
                        </textarea>
                    </div>

                    <div class="div_deg">
                        <label>Price</label>
                        <input type="number" name="price" value="{{ $data->price }}">
                    </div>

                    <div class="div_deg">
                        <label>Room Type</label>
                        <select name="type">
                            <option value="Regular" {{ $data->room_type == 'regular' ? 'selected' : '' }}>Regular</option>
                            <option value="Premium" {{ $data->room_type == 'premium' ? 'selected' : '' }}>Premium</option>
                            <option value="Deluxe" {{ $data->room_type == 'deluxe' ? 'selected' : '' }}>Deluxe</option>
                        </select>
                    </div>



                    <div class="div_deg">
                        <label>Free Wifi</label>
                        <select name="wifi">
                            <option value="Yes" {{ $data->wifi == 'yes' ? 'selected' : '' }}>Yes</option>
                            <option value="No" {{ $data->wifi == 'no' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>



                    


                    <div class="div_deg">
                        <label>Current Image</label>
                        <img style="margin:auto" width="100" src="/room/{{ $data->image }}">
                    </div>

                    <div class="div_deg">
                        <label>Upload Image</label>
                        <input type="file" name="image" >
                    </div>

                    <div class="div_deg">
                        <input class ="btn btn-warning"   type="submit" value="Update Room" >
                    </div>

                </form>
            </div>

          </div>
            </div>
               </div>
      <!-- Body section end-->

      

      <!-- Footer-->
        @include('admin.footer')

        <!-- End Footer-->
    
    <!-- JavaScript files-->
    <script src="admin/vendor/jquery/jquery.min.js"></script>
    <script src="admin/vendor/popper.js/umd/popper.min.js"> </script>
    <script src="admin/vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="admin/vendor/jquery.cookie/jquery.cookie.js"> </script>
    <script src="admin/vendor/chart.js/Chart.min.js"></script>
    <script src="admin/vendor/jquery-validation/jquery.validate.min.js"></script>
    <script src="admin/js/charts-home.js"></script>
    <script src="admin/js/front.js"></script>
  </body>
</html>