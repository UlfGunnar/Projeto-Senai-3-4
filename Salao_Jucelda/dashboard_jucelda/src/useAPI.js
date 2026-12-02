import { useEffect, useState } from "react";

const API = "/API";

export function useApi(endpoint, query = "") {
    const [dados, setDados] = useState(null);
    const [erro, setErro] = useState(null);
    const [carregando, setCarregando] = useState(true);

    useEffect(() => {
        const controller = new AbortController();
        const url = query ? `${API}/${endpoint}?${query}` : `${API}/${endpoint}`;

        setCarregando(true);
        setErro(null);

        fetch(url, { signal: controller.signal })
            .then((res) => {
                if (!res.ok) throw new Error(`Erro ${res.status}`);
                return res.json();
            })
            .then((json) => {
                setDados(json);
                setCarregando(false);
            })
            .catch((e) => {
                if (e.name === "AbortError") return;
                setErro(e.message);
                setCarregando(false);
            });

        return () => controller.abort();
    }, [endpoint, query]);

    return { dados, erro, carregando };
}