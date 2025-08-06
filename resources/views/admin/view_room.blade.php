<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
    <style>

@keyframes blink {
    0%, 100% { background-color: #d4edda; } /* green */
    50% { background-color: transparent; }
}

.blink-highlight {
    animation: blink 2s ease-in-out;
}

</style>





</head>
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


            <table class="table table-bordered table-hover table-striped align-middle shadow" style="background: #fff; border-radius: 12px; overflow: hidden;">
    <thead class="table-primary">
        <tr>
            <th>Room Title</th>
            <th>Description</th>
            <th>Price</th>
            <th>Room Type</th>
            <th>Wifi</th>
            <th>Image</th>
            <th>Delete</th>
            <th>Update</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $data )

        <tr @if(session('updated_room_id') == $data->id) class="blink-highlight" @endif>


            <td>{{ $data->room_title }}</td>
            <td>{{ $data->description }}</td>
            <td>{{ $data->price }}</td>
            <td>{{ $data->room_type }}</td>
            <td>{{ $data->wifi  }}</td>

            


            <td>
                <img src="{{ asset('room/' . $data->image) }}" alt="Room Image" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
            </td>
            <td>
               <a class="btn btn-danger" href="{{ url('delete_room', $data->id) }}" onclick="return confirm('Are you sure you want to delete this room?')">Delete</a>
            </td>

            <td>
               <a class="btn btn-warning" href="{{ url('update_room', $data->id) }}">Update</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
      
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
    <script>
    window.addEventListener('DOMContentLoaded', function () {
        const highlightedRow = document.querySelector('tr.highlight');
        if (highlightedRow) {
            setTimeout(() => {
                highlightedRow.classList.remove('highlight');
            }, 2000); // remove highlight after 2 seconds
        }
    });
</script>

<script>
    window.addEventListener('DOMContentLoaded', function () {
        const blinkingRow = document.querySelector('tr.blink-highlight');
        if (blinkingRow) {
            setTimeout(() => {
                blinkingRow.classList.remove('blink-highlight');
            }, 2000);
        }
    });
</script>
<script>
    window.addEventListener('DOMContentLoaded', function () {
        const blinkingRow = document.querySelector('tr.blink-highlight');
        if (blinkingRow) {
            // Scroll to the row smoothly and center it
            blinkingRow.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Remove blinking class after 2 seconds
            setTimeout(() => {
                blinkingRow.classList.remove('blink-highlight');
            }, 2000);
        }
    });
</script>


  </body>
</html>