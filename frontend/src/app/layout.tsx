import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "Asset Request Portal",
  description: "Internal system for company asset requests and approvals",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en" className="h-full antialiased">
      <body className="min-h-full flex flex-col">{children}</body>
    </html>
  );
}
