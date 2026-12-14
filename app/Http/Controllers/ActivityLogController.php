<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ActivityLogController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = Activity::query()
                ->with('causer:id,name')
                ->select([
                    'id',
                    'log_name',
                    'description',
                    'subject_type',
                    'subject_id',
                    'causer_id',
                    'causer_type',
                    'properties',
                    'created_at',
                ]);

            /*
        |--------------------------------------------------------------------------
        | Source Filter
        |--------------------------------------------------------------------------
        */

            $source = $request->input('source', 'real');

            // Empty source also defaults to real users.
            if (empty($source)) {
                $source = 'real';
            }

            if ($source === 'real') {

                $query->where('causer_type', \App\Models\User::class);
            } elseif ($source === 'faker') {

                $query->where(function ($q) {

                    $q->whereNull('causer_type')
                        ->orWhere('causer_type', '!=', \App\Models\User::class);
                });
            }

            /*
        |--------------------------------------------------------------------------
        | User Filter
        |--------------------------------------------------------------------------
        */

            if ($request->filled('user')) {

                $query->where('causer_id', $request->user);
            }

            /*
        |--------------------------------------------------------------------------
        | Log Name Filter
        |--------------------------------------------------------------------------
        */

            if ($request->filled('log_name')) {

                $query->where(
                    'log_name',
                    $request->log_name
                );
            }

            /*
        |--------------------------------------------------------------------------
        | Model Filter
        |--------------------------------------------------------------------------
        */

            if ($request->filled('model')) {

                $model = trim($request->model);

                $query->where(
                    'subject_type',
                    'like',
                    '%' . $model . '%'
                );
            }

            /*
        |--------------------------------------------------------------------------
        | Description Filter
        |--------------------------------------------------------------------------
        */

            if ($request->filled('description')) {

                $query->where(
                    'description',
                    'like',
                    '%' . trim($request->description) . '%'
                );
            }

            /*
        |--------------------------------------------------------------------------
        | Date Range Filter
        |--------------------------------------------------------------------------
        */

            if ($request->filled('from_date')) {

                $query->whereDate(
                    'created_at',
                    '>=',
                    $request->from_date
                );
            }

            if ($request->filled('to_date')) {

                $query->whereDate(
                    'created_at',
                    '<=',
                    $request->to_date
                );
            }

            // Latest activities first.
            $query->latest('created_at');

            /*
        |--------------------------------------------------------------------------
        | DataTables Response
        |--------------------------------------------------------------------------
        */

            return DataTables::of($query)

                ->addIndexColumn()

                // User
                ->addColumn('user', function ($activity) {

                    if ($activity->causer) {

                        return '<span class="activity-user">' .
                            e($activity->causer->name) .
                            '</span>';
                    }

                    if ($activity->causer_id) {

                        return '<span class="text-warning">' .
                            'ID: ' . e($activity->causer_id) .
                            '</span>';
                    }

                    return '<span class="text-muted">System</span>';
                })

                // Log Type
                ->addColumn('log', function ($activity) {

                    $color = match ($activity->log_name) {

                        'created' => 'success',

                        'updated' => 'warning',

                        'deleted' => 'danger',

                        default => 'info',
                    };

                    return '<span class="badge badge-' . $color . '">' .
                        e(ucfirst($activity->log_name)) .
                        '</span>';
                })

                // Description
                ->editColumn('description', function ($activity) {

                    return e(ucfirst($activity->description));
                })

                // Model
                ->addColumn('model', function ($activity) {

                    $model = $activity->subject_type
                        ? class_basename($activity->subject_type)
                        : 'System';

                    return '<span class="activity-model">' .
                        e($model) .
                        '</span>';
                })

                // Details Button
                ->addColumn('details', function ($activity) {

                    $properties = htmlspecialchars(
                        json_encode($activity->properties ?? [], JSON_UNESCAPED_UNICODE),
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    return '
                    <button
                        type="button"
                        class="btn btn-outline-primary btn-sm"
                        data-toggle="modal"
                        data-target="#propertyModal"
                        data-properties="' . $properties . '"
                        data-id="' . e($activity->id) . '">

                        <i class="fas fa-eye"></i>

                    </button>
                ';
                })

                // Date
                ->addColumn('date', function ($activity) {

                    return '<span class="activity-date"
                    title="' . e($activity->created_at->format('d M Y H:i:s')) . '">

                    <i class="far fa-clock mr-1"></i>

                    ' . e($activity->created_at->diffForHumans()) . '

                </span>';
                })

                ->rawColumns([
                    'user',
                    'log',
                    'model',
                    'details',
                    'date',
                ])

                ->make(true);
        }

        /*
    |--------------------------------------------------------------------------
    | Filter Options
    |--------------------------------------------------------------------------
    */

        $users = \App\Models\User::orderBy('name')
            ->pluck('name', 'id');

        $sources = [
            'real'  => 'Original User Actions',
            'faker' => 'Seeder / System Logs',
        ];

        return view(
            'backend.activity_logs.index',
            compact('users', 'sources')
        );
    }


    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->delete();

        return redirect()->back()->with('success', 'Log deleted successfully');
    }
}
