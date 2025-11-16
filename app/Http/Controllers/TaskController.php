<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = DB::table('task')
        ->orderBy('id','desc')
        ->paginate(5);

        return view('task.index', ['tasks' => $tasks]);

    }

    public function create(){
        return view('task.create');
    }


    public function store(Request $request){
        $imagePath=null;
        $title = $request->title;
        $description = $request->desc;

        if($request->hasFile('image')){
            $imagePath = $request->file('image')->store('tasks','public');
        }



     DB::table('task')->insert([
            'title'=> $title,
            'desc'=> $description,
            'image'=> $imagePath,
            'created_at' => now(),
            'updated_at' => now()

        ]);

        return redirect()->route('tasks.index')->with('success','Task Added successfully');

    }


    public function edit($id){

      $tasks=  DB::table('task')->where('id', $id)->first();
        return view('task.edit',['task'=> $tasks]);
    }


    public function update(Request $request, $id){

         $title = $request->title;
        $description = $request->desc;

        $tasksOld= DB::table('task')->where('id', $id)->first();
        $imagePath=$tasksOld->image;

        if($request->hasFile('image')){
            // Delete Old image if exits
            Storage::disk('public')->delete($imagePath);

            // Store new image
             $imagePath = $request->file('image')->store('tasks','public');
        }



        DB::table('task')->where('id', $id)->update([
            'title'=> $title,
            'desc'=> $description,
            'image'=> $imagePath,
            'updated_at'=> now()
        ]) ;

        return redirect()->route('tasks.index')->with('success','Task Update successfully');
    }

    public function destroy($id){
        $taskOld= DB::table('task')->where('id', $id)->first();
        $imagePath=$taskOld->image;

        if($imagePath && Storage::disk('public')->exists($imagePath)){
            Storage::disk('public')->delete($imagePath);
        }

        DB::table('task')->where('id', $id)->delete();

        return redirect()->route('tasks.index')->with('success','Task Delete successfully');
    }
}
