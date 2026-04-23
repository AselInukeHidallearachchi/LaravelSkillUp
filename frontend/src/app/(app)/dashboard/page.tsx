const checklist = [
  "JWT authentication + protected routes",
  "Role-based sidebar and permissions",
  "Asset request listing and filters",
  "Approval queue panel",
];

export default function DashboardPage() {
  return (
    <main className="min-h-screen bg-slate-100 p-6">
      <div className="mx-auto max-w-5xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 className="text-2xl font-semibold text-slate-900">Dashboard Skeleton</h1>
        <p className="mt-2 text-slate-600">
          Frontend bootstrap is complete. Next milestones will replace this with live API
          data.
        </p>

        <ul className="mt-6 grid gap-3 sm:grid-cols-2">
          {checklist.map((item) => (
            <li
              key={item}
              className="rounded-lg border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700"
            >
              {item}
            </li>
          ))}
        </ul>
      </div>
    </main>
  );
}
