<?php

namespace App\Http\Controllers\Superadm;

use App\Http\Controllers\Controller;
use App\Models\StateLeader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StateLeaderController extends Controller
{
    private const RULES = [
        'name'        => 'required|string|max:255',
        'designation' => 'required|string|max:255',
        'sequence'    => 'required|integer|min:0|max:99999',
        'photo'       => 'nullable|image|mimes:jpeg,jpg,png,webp|max:3072',
    ];

    private const MESSAGES = [
        'name.required'        => 'कृपया नाव टाका.',
        'designation.required' => 'कृपया पद टाका.',
        'sequence.required'    => 'कृपया क्रम टाका.',
        'sequence.integer'     => 'क्रम फक्त अंकात टाका.',
        'sequence.min'         => 'क्रम ० किंवा त्यापेक्षा जास्त हवा.',
        'sequence.max'         => 'क्रम ९९९९९ पेक्षा जास्त नको.',
        'photo.image'          => 'फोटो JPG, PNG किंवा WEBP हवा.',
        'photo.mimes'          => 'फोटो JPG, PNG किंवा WEBP हवा.',
        'photo.max'            => 'फोटो ३ MB पेक्षा लहान हवा.',
        'photo.uploaded'       => 'फोटो upload झाला नाही. लहान फोटो निवडा.',
    ];

    public function list()
    {
        $leaders = StateLeader::where('is_deleted', 0)->orderBy('sequence')->orderBy('id')->get();
        return view('superadm.state-leaders.list', compact('leaders'));
    }

    public function add()
    {
        return view('superadm.state-leaders.form', ['leader' => new StateLeader(['sequence' => StateLeader::where('is_deleted', 0)->max('sequence') + 1])]);
    }

    public function save(Request $request)
    {
        $data = $request->validate(self::RULES, self::MESSAGES);
        unset($data['photo']);
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('state-leaders', 'public');
        }
        StateLeader::create($data);

        return redirect()->route('state-leaders.list')->with('success', 'माहिती जोडली.');
    }

    public function edit($id)
    {
        return view('superadm.state-leaders.form', ['leader' => $this->find($id)]);
    }

    public function update(Request $request, $id)
    {
        $leader = $this->find($id);
        $data = $request->validate(self::RULES, self::MESSAGES);
        unset($data['photo']);
        $old = $leader->photo;
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('state-leaders', 'public');
        }
        $leader->update($data);
        if ($old && $old !== $leader->photo) {
            Storage::disk('public')->delete($old);
        }

        return redirect()->route('state-leaders.list')->with('success', 'माहिती बदलली.');
    }

    public function updateStatus($id)
    {
        $leader = $this->find($id);
        $leader->update(['is_active' => $leader->is_active ? 0 : 1]);

        return redirect()->route('state-leaders.list')->with('success', $leader->is_active ? 'आता website वर दिसेल.' : 'Website वरून लपवले.');
    }

    public function delete($id)
    {
        $leader = $this->find($id);
        if ($leader->photo) {
            Storage::disk('public')->delete($leader->photo);
        }
        $leader->update(['is_deleted' => 1, 'photo' => null]);

        return redirect()->route('state-leaders.list')->with('success', 'माहिती काढली.');
    }

    private function find($id)
    {
        return StateLeader::where('is_deleted', 0)->findOrFail($id);
    }
}
