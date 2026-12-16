import { useState } from 'react'
import { Button } from '@/components/ui/button'

export default function ApiStatus() {
  const [message, setMessage] = useState('')
  const [checking, setChecking] = useState(false)

  async function checkApi() {
    setChecking(true)
    setMessage('Checking Laravel…')

    try {
      const response = await fetch('/api/status', {
        headers: { Accept: 'application/json' },
      })

      if (!response.ok) {
        throw new Error(`Laravel returned HTTP ${response.status}`)
      }

      const data = await response.json()
      setMessage(`Laravel API status: ${data.status}`)
    } catch (error) {
      setMessage(`Connection check failed: ${error.message}`)
    } finally {
      setChecking(false)
    }
  }

  return (
    <section className="space-y-2">
      <Button type="button" onClick={checkApi} disabled={checking}>
        Check Laravel API
      </Button>
      <p role="status">{message}</p>
    </section>
  )
}