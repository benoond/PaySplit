<?php

namespace App\Http\Controllers;

use App\Services\ManualSplitService;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Throwable;

class ManualSplitController extends Controller
{
    public function __construct(
        private ManualSplitService $manualSplitService
    ) {}

    public function index(Request $request)
    {
        try {
            $preview = $this->manualSplitService->preview(
                $request->user()
            );

            return view('manual-splits.index', [
                'preview' => $preview,
                'error' => null,
            ]);

        } catch (InvalidArgumentException $exception) {

            return view('manual-splits.index', [
                'preview' => null,
                'error' => $exception->getMessage(),
            ]);

        } catch (Throwable $exception) {

            report($exception);

            return view('manual-splits.index', [
                'preview' => null,
                'error' => 'Unable to load the manual split preview. Please try again.',
            ]);
        }
    }

    public function store(Request $request)
    {
        try {
            $execution = $this->manualSplitService->execute(
                $request->user()
            );

            return redirect()
                ->route('split-executions.show', $execution->id)
                ->with('success', 'Manual split completed successfully.');

        } catch (InvalidArgumentException $exception) {

            return redirect()
                ->route('manual-splits.index')
                ->with('error', $exception->getMessage());

        } catch (Throwable $exception) {

            report($exception);

            return redirect()
                ->route('manual-splits.index')
                ->with('error', 'Manual split could not be completed. Please try again.');
        }
    }
}
