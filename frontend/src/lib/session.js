const headers = { Accept: 'application/json' }

export async function fetchAccount() {
  const response = await fetch('/api/admin/account', { headers, cache: 'no-store' })
  if (response.status === 401 || response.status === 403) return null
  if (!response.ok) throw new Error('Unable to reach AIMS.')
  return response.json()
}

async function post(action, fields) {
  const tokenResponse = await fetch('/api/admin/csrf', { headers, cache: 'no-store' })
  if (!tokenResponse.ok) throw new Error('Unable to connect. Please try again.')
  const { token } = await tokenResponse.json()
  const response = await fetch('/api/admin/' + action, {
    method: 'POST',
    headers: { ...headers, 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
    body: JSON.stringify(fields),
  })
  if (response.status === 429) throw new Error('Too many attempts. Try again in a minute.')
  if (response.status === 422) throw new Error('The email or password is incorrect.')
  if (!response.ok) throw new Error('The request could not be completed. Please try again.')
}

export const signIn = (email, password) => post('login', { email, password })
export const signOut = () => post('logout', {})
