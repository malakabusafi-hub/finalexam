<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $tasks = Task::with(['user', 'category'])->orderBy('id', 'desc')->paginate(10);
        return response()->view('cms.Task.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return response()->view('cms.Task.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $validator = Validator($request->all(), [
            'title'       => 'required|string|min:3|max:20',
            'category_id' => 'required',
        ], [
            'title.required'       => 'هذا الحقل مطلوب ',
            'title.min'            => 'لا يقبل اقل من 3 حروف ',
            'title.max'            => 'لا يقبل اكثر من 20 حروف ',
            'category_id.required' => 'هذا الحقل مطلوب ',

        ]);
        if ($validator->fails()) {
            return response()->json([
                'icon'  => 'error',
                'title' => $validator->getMessageBag()->first(),

            ], 400);
        } else {
            $tasks              = new Task();
            $tasks->title       = $request->input('title');
            $tasks->description = $request->input('description');
            $tasks->status      = $request->input('status');
            $tasks->category_id = $request->input('category_id');
            $tasks->user_id     = $request->input('user_id');
            $isSaved            = $tasks->save();

            return response()->json([
                'icon'  => 'success',
                'title' => 'Created is Successfuly',

            ], 200);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $tasks = Task::findOrFail($id);
        return response()->view('cms.Task.show', compact('tasks'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $tasks      = Task::findOrFail($id);
        $categories = Category::all();
        return response()->view('cms.Task.edit', compact('tasks', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $validator = Validator($request->all(), [
            'title'       => 'required|string|min:3|max:20',
            'category_id' => 'required',
        ], [
            'title.required'       => 'هذا الحقل مطلوب ',
            'title.min'            => 'لا يقبل اقل من 3 حروف ',
            'title.max'            => 'لا يقبل اكثر من 20 حروف ',
            'category_id.required' => 'هذا الحقل مطلوب ',

        ]);
        if (! $validator->fails()) {

            $tasks              = Task::findOrFail($id);
            $tasks->title       = $request->input('title');
            $tasks->description = $request->input('description');
            $tasks->status      = $request->input('status');
            $tasks->category_id = $request->input('category_id');
            $tasks->user_id     = $request->input('user_id');
            $isUpdated          = $tasks->save();

            return ['redirect' => route('tasks.index')];
            // return response()->json([
            //     'icon'  => 'success',
            //     'title' => 'Updated is Successfuly',

            // ], 200);

        } else {
            return response()->json([
                'icon'  => 'error',
                'title' => $validator->getMessageBag()->first(),

            ], 400);

        }

    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $tasks = Task::destroy($id);

    }
    public function trashed()
    {
        //
        $tasks = Task::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return response()->view('cms.Task.trashed', compact('tasks'));
    }
    public function restore($id)
    {
        //
        $tasks = Task::onlyTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Task restored successfully');
    }
    public function force($id)
    {
        //
        $tasks = Task::onlyTrashed()->findOrFail($id)->forceDelete();
        return back()->with('success', 'Task deleted successfully');
    }
    public function forceAll()
    {
        //
        $tasks = Task::onlyTrashed()->forceDelete();
        return back()->with('success', 'Task deleted successfully');
    }
}
