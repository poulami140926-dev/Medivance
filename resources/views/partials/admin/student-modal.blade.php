<!-- ADD STUDENT MODAL -->
<div id="studentModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
  <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">

    <div class="flex items-center justify-between">
      <div>
        <h3 class="text-lg font-bold text-navy">Add New Student</h3>
        <p class="mt-1 text-xs text-slate-400">Enter student information.</p>
      </div>
      <button onclick="closeModal()" class="rounded-lg p-2 hover:bg-slate-100">✕</button>
    </div>

    <form id="studentForm" method="POST" action="#" class="mt-5 space-y-4">
      @csrf
      <div>
        <label class="mb-2 block text-xs font-semibold">Student Name</label>
        <input required name="name" type="text" placeholder="Full name"
        class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-navy">
      </div>

      <div>
        <label class="mb-2 block text-xs font-semibold">Email Address</label>
        <input required name="email" type="email" placeholder="student@email.com"
        class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-navy">
      </div>

      <div>
        <label class="mb-2 block text-xs font-semibold">Course</label>
        <select required name="course" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-navy">
          <option value="">Select Course</option>
          <option>NEET Preparation</option>
          <option>JEE Advanced</option>
          <option>CBSE</option>
          <option>Olympiad</option>
        </select>
      </div>

      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeModal()"
        class="rounded-lg border border-slate-200 px-4 py-2.5 text-xs font-semibold">
          Cancel
        </button>
        <button type="submit"
        class="rounded-lg bg-gold px-4 py-2.5 text-xs font-bold text-navy hover:bg-yellow-400">
          Save Student
        </button>
      </div>
    </form>
  </div>
</div>
