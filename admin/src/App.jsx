import { useEffect, useState } from 'react'
function App() {
  const [data, setData] = useState(null)
  const [error, setError] = useState(null)
  useEffect(() => {
    fetch('/api/ping')
        .then((r) => r.json())
        .then(setData)
        .catch((e) => setError(String(e)))
  }, [])
  return (
      <div>
        <h1>API ping</h1>
        <pre>{error ?? JSON.stringify(data, null, 2)}</pre>
      </div>
  )
}
export default App