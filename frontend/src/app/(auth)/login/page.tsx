export default function LoginPage() {
  return (
    <main className="flex min-h-screen items-center justify-center bg-[linear-gradient(135deg,#edf2f7_0%,#dbeafe_100%)] p-6">
      <section className="w-full max-w-md rounded-2xl border border-slate-300 bg-white p-8 shadow-lg">
        <h1 className="text-2xl font-semibold text-slate-900">Sign In</h1>
        <p className="mt-2 text-sm text-slate-600">
          UI scaffolding for Day 1-3. JWT login wiring starts on Day 4.
        </p>

        <form className="mt-6 space-y-4">
          <label className="block text-sm font-medium text-slate-700">
            Email
            <input
              type="email"
              className="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none ring-blue-200 transition focus:ring-2"
              placeholder="employee@example.com"
            />
          </label>

          <label className="block text-sm font-medium text-slate-700">
            Password
            <input
              type="password"
              className="mt-2 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm outline-none ring-blue-200 transition focus:ring-2"
              placeholder="••••••••"
            />
          </label>

          <button
            type="button"
            className="w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700"
          >
            Login (Coming Next)
          </button>
        </form>
      </section>
    </main>
  );
}
