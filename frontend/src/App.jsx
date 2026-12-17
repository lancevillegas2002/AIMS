import { useEffect, useState } from 'react'
import DashboardPage from '@/pages/DashboardPage'
import LoginPage from '@/pages/LoginPage'
import { Button } from '@/components/ui/button'
import { fetchAccount, signOut } from '@/lib/session'

export default function App() {
  const [state, setState] = useState({ screen: 'loading', account: null })

  function refresh() {
    return fetchAccount().then(
      (account) => {
        history.replaceState(null, '', account ? '/dashboard' : '/login')
        setState({ screen: account ? 'dashboard' : 'login', account })
      },
      () => setState({ screen: 'offline', account: null }),
    )
  }
  useEffect(() => { refresh() }, [])

  async function logOut() {
    try { await signOut() } finally { await refresh() }
  }

  if (state.screen === 'dashboard') return <DashboardPage account={state.account} onSignOut={logOut} />
  if (state.screen === 'login') return <LoginPage onSignedIn={refresh} />
  return (
    <main className="grid min-h-svh place-items-center">
      {state.screen === 'loading'
        ? <p role="status" className="text-muted-foreground">Loading…</p>
        : <div className="grid gap-3 text-center"><p role="alert">Unable to reach AIMS.</p><Button onClick={refresh}>Retry connection</Button></div>}
    </main>
  )
}
