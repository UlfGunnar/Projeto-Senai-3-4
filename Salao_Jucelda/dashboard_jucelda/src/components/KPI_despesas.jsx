export default function KpiDespesas({ valor = 0 }) {
  return (
    <div className="w-full rounded-card border border-borda bg-white p-5">
      <p className="text-sm font-semibold text-suave">Despesas</p>
      <p className="mt-2 text-2xl font-bold text-primaria">
        {valor.toLocaleString("pt-BR", { style: "currency", currency: "BRL" })}
      </p>
    </div>
  );
}
