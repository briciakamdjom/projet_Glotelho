export default defineEventHandler(async (event) => {
  const body = await readBody(event)

  console.log('📥 Nouveau produit reçu :', body)

  // INSERTION BD ICI (await obligatoire)

  return {
    success: true,
    data: body
  }
})