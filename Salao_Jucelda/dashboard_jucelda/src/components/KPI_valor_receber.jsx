import { useState } from "react";
import { Eye, EyeOff } from "lucide-react";

export default function KpiValorReceber({ valor = 0 }) {
  const [visivel, setVisivel] = useState(true); // começa sempre visível

  return (
    <div className="w-full rounded-card border border-borda bg-white p-5">
      <div className="flex items-center justify-between">
        <p className="text-sm font-semibold text-suave">Valor a Receber</p>
        <button
          type="button"
          onClick={() => setVisivel(!visivel)}
          aria-label={visivel ? "Ocultar valor" : "Mostrar valor"}
          className="cursor-pointer rounded-controle px-2 py-1 text-suave hover:bg-menu hover:text-primaria-escura focus-visible:outline-2 focus-visible:outline-primaria"
        >
          {visivel ? <Eye size={18} /> : <EyeOff size={18} />}
        </button>
      </div>

      <p className="mt-2 text-2xl font-bold text-primaria">
        {visivel
          ? valor.toLocaleString("pt-BR", { style: "currency", currency: "BRL" })
          : "R$ ••••"}
      </p>
    </div>
  );
}
