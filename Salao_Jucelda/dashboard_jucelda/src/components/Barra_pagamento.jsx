import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from "recharts";
import { useApi } from "./../useAPI";
import Card from "./Card";

const meses = ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul", "Ago", "Set", "Out", "Nov", "Dez"];

function rotuloMes(anoMes) {
  const [ano, mes] = anoMes.split("/");
  return `${meses[Number(mes) - 1]}/${ano.slice(2)}`;
}

export default function GraficoBarras({query}) {
  const { dados, erro, carregando } = useApi("Receita_bruta_mensal.php", query);

  if (carregando) return <p className="text-suave">Carregando...</p>;
  if (erro) return <p className="text-suave">Erro: {erro}</p>;
  if (!dados || dados.length === 0) return <p className="text-suave">Sem dados para exibir.</p>;

  return (
    <Card titulo="Receita bruta por mês" className="flex h-96 flex-col">
      <div className="min-h-0 flex-1">
        <ResponsiveContainer width="100%" height="100%">
          <BarChart data={dados}>
            <CartesianGrid strokeDasharray="3 3" stroke="#d8e0d9" vertical={false} />
            <XAxis dataKey="mes_ano" tickFormatter={rotuloMes} stroke="#59665c" />
            <YAxis stroke="#59665c" />
            <Tooltip labelFormatter={rotuloMes} />
            <Legend />
            <Bar dataKey="total_receita_bruta" name="Receita Bruta" fill="#2f7047" radius={[3, 3, 0, 0]} />
          </BarChart>
        </ResponsiveContainer>
      </div>
    </Card>
  );
}
