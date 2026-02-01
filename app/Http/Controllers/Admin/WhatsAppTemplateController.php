<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsAppTemplate;
use Illuminate\Http\Request;

class WhatsAppTemplateController extends Controller
{
    /**
     * Display a listing of WhatsApp templates.
     */
    public function index(Request $request)
    {
        $query = WhatsAppTemplate::latest();

        // Filter by type
        if ($request->has('type') && $request->type !== '') {
            $query->where('type', $request->type);
        }

        // Search by name
        if ($request->has('search') && $request->search !== '') {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $templates = $query->paginate(15)->withQueryString();

        return view('admin.whatsapp-templates.index', compact('templates'));
    }

    /**
     * Show the form for creating a new template.
     */
    public function create()
    {
        return view('admin.whatsapp-templates.create');
    }

    /**
     * Store a newly created template.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:whatsapp_templates,name',
            'template_name' => 'nullable|string|max:255',
            'message' => 'required|string|max:4096',
            'type' => 'required|in:quotation,bill,payment,lead,campaign,custom',
            'variables' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $template = WhatsAppTemplate::create([
            'name' => $validated['name'],
            'template_name' => $validated['template_name'] ?? null,
            'message' => $validated['message'],
            'type' => $validated['type'],
            'variables' => $validated['variables'] ? explode(',', $validated['variables']) : null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('admin.whatsapp-templates.show', $template)
            ->with('success', 'WhatsApp template created successfully.');
    }

    /**
     * Display the specified template.
     */
    public function show(WhatsAppTemplate $whatsAppTemplate)
    {
        return view('admin.whatsapp-templates.show', compact('whatsAppTemplate'));
    }

    /**
     * Show the form for editing the template.
     */
    public function edit(WhatsAppTemplate $whatsAppTemplate)
    {
        return view('admin.whatsapp-templates.edit', compact('whatsAppTemplate'));
    }

    /**
     * Update the template.
     */
    public function update(Request $request, WhatsAppTemplate $whatsAppTemplate)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:whatsapp_templates,name,' . $whatsAppTemplate->id,
            'template_name' => 'nullable|string|max:255',
            'message' => 'required|string|max:4096',
            'type' => 'required|in:quotation,bill,payment,lead,campaign,custom',
            'variables' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $whatsAppTemplate->update([
            'name' => $validated['name'],
            'template_name' => $validated['template_name'] ?? null,
            'message' => $validated['message'],
            'type' => $validated['type'],
            'variables' => $validated['variables'] ? explode(',', $validated['variables']) : null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->route('admin.whatsapp-templates.show', $whatsAppTemplate)
            ->with('success', 'WhatsApp template updated successfully.');
    }

    /**
     * Remove the template.
     */
    public function destroy(WhatsAppTemplate $whatsAppTemplate)
    {
        $whatsAppTemplate->delete();

        return redirect()->route('admin.whatsapp-templates.index')
            ->with('success', 'WhatsApp template deleted successfully.');
    }

    /**
     * Toggle template status
     */
    public function toggleStatus(WhatsAppTemplate $whatsAppTemplate)
    {
        $whatsAppTemplate->update([
            'is_active' => !$whatsAppTemplate->is_active
        ]);

        return back()->with('success', 'Template status updated successfully.');
    }
}

