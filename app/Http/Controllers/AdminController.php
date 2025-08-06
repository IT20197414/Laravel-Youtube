<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use App\Models\Room;

class AdminController extends Controller
{
    public function index(){
        if(Auth::id()){
            $usertype = Auth::user()->usertype;

            if($usertype == 'user') {
                return view('home.index');
            } else if($usertype == 'admin') {
                return view('admin.index');
            } 

            else{

                return redirect()->back();
            }

        }
    }

    public function home(){
        return view('home.index');
    }

    public function create_room(){
        return view('admin.create_room');
    }

    public function view_room(){

        $data = Room::all();
        return view('admin.view_room',compact('data'));
    }

//     public function edit_room(Request $request, $id)
// {
//     //  Debug: Show all submitted form data
//     dd($request->all());

//     // Find the room by ID
//     $room = Room::find($id);

//     if (!$room) {
//         return redirect()->back()->with('error', 'Room not found.');
//     }

//     // Update room fields
//     $room->room_title = $request->input('title');
//     $room->description = $request->input('description');
//     $room->price = $request->input('price');
//     $room->wifi = $request->input('wifi');
//     $room->room_type = $request->input('type');

//     // Handle image upload
//     if ($request->hasFile('image')) {
//         // Optionally delete the old image
//         if ($room->image && file_exists(public_path('room/' . $room->image))) {
//             unlink(public_path('room/' . $room->image));
//         }

//         $image = $request->file('image');
//         $imagename = time() . '.' . $image->getClientOriginalExtension();
//         $image->move(public_path('room'), $imagename);
//         $room->image = $imagename;
//     }

//     // Save updated room
//     $room->save();

//     return redirect()->back()->with('success', 'Room updated successfully.');
// }

public function edit_room(Request $request, $id)
{
    // Find the room by ID
    $room = Room::find($id);

    if (!$room) {
        return redirect()->back()->with('error', 'Room not found.');
    }

    // Update room fields
    $room->room_title = $request->input('title');
    $room->description = $request->input('description');
    $room->price = $request->input('price');
    $room->wifi = $request->input('wifi');
    $room->room_type = $request->input('type');

    // Handle image upload
    if ($request->hasFile('image')) {
        // Delete old image
        if ($room->image && file_exists(public_path('room/' . $room->image))) {
            unlink(public_path('room/' . $room->image));
        }

        // Upload new image
        $image = $request->file('image');
        $imagename = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('room'), $imagename);
        $room->image = $imagename;
    }

    // Save updates
    $room->save();

    return redirect()->route('view_room')->with('updated_room_id', $room->id);




}


public function delete_room($id)
{
    $room = Room::find($id);
    if ($room) {
        // Optionally delete the image file from storage
        if ($room->image && file_exists(public_path('room/' . $room->image))) {
            unlink(public_path('room/' . $room->image));
        }
        $room->delete();
    }
    return redirect()->back();
}


public function update_room($id)
{
    $data = Room::find($id);
    // if ($room) {
    //     // Optionally delete the image file from storage
    //     if ($room->image && file_exists(public_path('room/' . $room->image))) {
    //         unlink(public_path('room/' . $room->image));
    //     }
    //     $room->delete();
    // }
    return view('admin.update_room',compact('data'));
}

    public function add_room(Request $request){

        $data = new Room();
        $data->room_title = $request->title;
        $data->description = $request->description;
        $data->price = $request->price; 
        $data->wifi = $request->wifi;
        $data->room_type = $request->type;
        $image = $request->image;

        if($image){
            $imagename = time().'.'.$image->getClientOriginalExtension();
            $request->image->move('room', $imagename);
            $data->image = $imagename;
        }

        $data->save();

        return redirect()->back();

    }


//      public function edit_room(Request $request, $id)
// {
//     // Find the room by ID
//     $room = Room::find($id);

//     if (!$room) {
//         return redirect()->back()->with('error', 'Room not found.');
//     }

//     // Update room fields
//     $room->room_title = $request->input('title');
//     $room->description = $request->input('description');
//     $room->price = $request->input('price');
//     $room->wifi = $request->input('wifi');
//     $room->room_type = $request->input('type');

//     // Handle image upload
//     if ($request->hasFile('image')) {
//         // Optionally delete the old image
//         if ($room->image && file_exists(public_path('room/' . $room->image))) {
//             unlink(public_path('room/' . $room->image));
//         }

//         $image = $request->file('image');
//         $imagename = time() . '.' . $image->getClientOriginalExtension();
//         $image->move(public_path('room'), $imagename);
//         $room->image = $imagename;
//     }

//     // Save updated room
//     $room->save();

//     return redirect()->back()->with('success', 'Room updated successfully.');
// }

}
