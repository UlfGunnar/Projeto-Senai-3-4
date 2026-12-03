import KPI_valor_receber from "./components/KPI_valor_receber";
import KPI_receita_bruta from "./components/KPI_receita_bruta";
import KPI_despesas from "./components/KPI_despesas";
import KPI_lucro from "./components/KPI_lucro";
import Grafico_linha from "./components/Linha_clientes_atendidos";
import Grafico_barra from "./components/Barra_pagamento";
import Grafico_pizza from "./components/Pizza_Servico";
import Layout from "./components/Layout";
import Card from "./components/Card";
import { useApi } from "./useAPI";
import { useState } from "react";

export default function App() {
  const [ano, setAno] = useState("");

  const query = ano ? `ano=${ano}` : "";

  const { dados: kpis, erro, carregando } = useApi("KPI.php", query);
  const { dados: anos } = useApi("Anos.php"); 

  return (
    <Layout>
      <Card titulo="Dashboard">
        <p className="mb-5 text-suave">Resumo financeiro e atendimentos do salão.</p>

        <div className="flex flex-wrap items-center gap-2.5">
          <label htmlFor="ano" className="font-semibold">Ano</label>
          <select
            id="ano"
            value={ano}
            onChange={(e) => setAno(e.target.value)}
            className="min-h-10 rounded-controle border border-borda-forte bg-white px-2.5 py-2 text-texto focus:border-primaria focus:outline-2 focus:outline-menu-ativo"
          >
          <option value="">Todos</option>
            {(anos ?? []).map((a) => (
              <option key={a} value={a}>{a}</option>
            ))}
          </select>
        </div>
      </Card>

      <div className="flex flex-col gap-4 lg:flex-row">
        <div className="flex flex-col gap-4 lg:w-64 lg:shrink-0">
          {carregando && <p className="text-suave">Carregando KPIs...</p>}
          {erro && <p className="text-suave">Erro nos KPIs: {erro}</p>}

          {kpis && (
            <>
              <KPI_valor_receber valor={kpis.Valor_receber} />
              <KPI_receita_bruta valor={kpis.Receita_bruta} />
              <KPI_despesas valor={kpis.Valor_despesa} />
              <KPI_lucro valor={kpis.Valor_lucro} />
            </>
          )}
        </div>

        <div className="min-w-0 flex-1">
          <Grafico_pizza query={query}/>
        </div>
      </div>

      <Grafico_linha query={query}/>
      <Grafico_barra query={query}/>
    </Layout>
  );
}
