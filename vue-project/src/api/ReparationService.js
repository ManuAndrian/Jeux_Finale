import axios from 'axios'

export async function getReparationsParVoiture(voitureId) {
  const { data } = await axios.get(
    `http://localhost:8000/api/voitures/${voitureId}/reparations`
  )
  return data
}
