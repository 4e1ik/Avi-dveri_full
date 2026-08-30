import { useEffect, useState } from 'react'

function App() {
    const [data, setData] = useState(null)
    const [error, setError] = useState(null)

    useEffect(() => {
        fetch('https://avi-dveri.local/api/ping')   // <-- полный URL
            .then((r) => {
                if (!r.ok) throw new Error('Network response was not ok')
                return r.json()
            })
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