import { useEffect } from 'react'
import { AppSidebar } from '@/components/app-sidebar'
import { ThemeToggle } from '@/components/theme-toggle'
import { Separator } from '@/components/ui/separator'
import { SidebarInset, SidebarProvider, SidebarTrigger } from '@/components/ui/sidebar'
import { TooltipProvider } from '@/components/ui/tooltip'

export default function DashboardPage({ account, onSignOut }) {
  useEffect(() => { document.title = 'Dashboard · Boss Cargo' }, [])
  return (
    <TooltipProvider>
      <SidebarProvider>
        <AppSidebar variant="inset" account={account} onSignOut={onSignOut} />
        <SidebarInset>
          <header className="flex h-14 shrink-0 items-center gap-2 px-4">
            <SidebarTrigger className="-ml-1" />
            <Separator orientation="vertical" className="mr-2 data-vertical:h-4 data-vertical:self-auto" />
            <nav aria-label="Breadcrumb" className="text-sm"><span aria-current="page">Dashboard</span></nav>
            <div className="ml-auto"><ThemeToggle /></div>
          </header>
          <main className="flex flex-1 flex-col gap-4 px-6 pb-6 pt-2">
            <h1 className="text-3xl font-semibold tracking-tight">Dashboard</h1>
            <div className="min-h-60 flex-1 rounded-xl border border-dashed" aria-hidden="true" />
          </main>
        </SidebarInset>
      </SidebarProvider>
    </TooltipProvider>
  )
}
