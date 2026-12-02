import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from "recharts";
import { useApi } from "./../useAPI";
import Card from "./Card";

const meses = ["Jan", "Fev", "Mar", "Abr", "Mai", "Jun", "Jul", "Ago", "Set", "Out", "Nov", "Dez"];

function rotuloMes(anoMes) {
  const [ano, mes] = anoMes.split("/"); // separa o ano e o mês pelo "/"
  return `${meses[Number(mes) - 1]}/${ano.slice(2)}`; // converte o mês numérico para o nome
}

export default function GraficoDoisEixos({query}) {
  const { dados, erro, carregando } = useApi("Clientes_atendidos.php", query);

  if (carregando) return <p className="text-suave">Carregando...</p>;
  if (erro) return <p className="text-suave">Erro: {erro}</p>;
  if (!dados || dados.length === 0) return <p className="text-suave">Sem dados para exibir.</p>;

  return (
    <Card titulo="Clientes atendidos por mês" className="flex h-96 flex-col">
      <div className="min-h-0 flex-1">
        <ResponsiveContainer width="100%" height="100%">
          <LineChart data={dados}>
            <CartesianGrid strokeDasharray="3 3" stroke="#d8e0d9" />
            <XAxis dataKey="ano_mes" tickFormatter={rotuloMes} stroke="#59665c" tick={{ fill: "#59665c", fontSize: 12 }} />
            <YAxis stroke="#59665c" allowDecimals={false} />
            <Tooltip labelFormatter={rotuloMes} />
            <Legend />
            <Line type="monotone" dataKey="total_clientes" name="Clientes atendidos" stroke="#2f7047" strokeWidth={2} />
          </LineChart>
        </ResponsiveContainer>
      </div>
    </Card>
  );
}
