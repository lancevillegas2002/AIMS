import { useState } from 'react'
import { Moon, Sun } from 'lucide-react'
import { Button } from '@/components/ui/button'

// One click flips light and dark; the choice is remembered in localStorage.
export function ThemeToggle() {
  const [dark, setDark] = useState(() => document.documentElement.classList.contains('dark'))
  function toggle() {
    const next = !dark
    document.documentElement.classList.toggle('dark', next)
    try { localStorage.setItem('aims.theme', next ? 'dark' : 'light') } catch { /* applies to this page only */ }
    setDark(next)
  }
  const label = dark ? 'Switch to light mode' : 'Switch to dark mode'
  return (
    <Button variant="ghost" size="icon" onClick={toggle} aria-label={label} title={label}>
      {dark ? <Sun /> : <Moon />}
    </Button>
  )
}
