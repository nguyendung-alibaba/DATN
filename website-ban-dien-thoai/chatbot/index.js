import express from "express";
import OpenAI from "openai";
import fs from "fs";
import cors from "cors";

const app = express();
app.use(express.json());
app.use(cors());

const PORT = 3000;

// 🔑 config OpenAI qua OpenRouter
const openai = new OpenAI({
  apiKey: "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", // ⚠️ thay bằng key thật
  baseURL: "https://openrouter.ai/api/v1",
  defaultHeaders: {
    "HTTP-Referer": "https://ngocnv.top", // optional
    "X-Title": "NgocNV.Top",              // optional
  },
});

// đọc JSON 1 lần khi khởi động server
let products = [];
try {
  const rawData = fs.readFileSync("./product.json", "utf8");
  const db = JSON.parse(rawData);
  products = db.products || [];
} catch (err) {
  console.error("❌ Lỗi đọc product.json:", err.message);
}

app.get("/", (req, res) => {
  res.send("✅ Chatbot server đang chạy...");
});

app.post("/chat", async (req, res) => {
  const mess = req.body.message || "";

  const prompt = `Cửa hàng BHMedia có 1 danh sách sản phẩm dạng JSON: ${JSON.stringify(products)}.
Khách hỏi: "${mess}".
👉 Hãy gợi ý tối đa 3 sản phẩm phù hợp nhất (ít hơn thì chỉ trả 1).
👉 Trả về tên sản phẩm + link (dùng thẻ <a> với thuộc tính url trong JSON).
👉 Viết ngắn gọn, thân thiện.`;

  try {
    const completion = await openai.chat.completions.create({
      model: "deepseek/deepseek-chat-v3-0324:free",
      messages: [{ role: "user", content: prompt }],
    });

    res.json({
      reply: completion.choices[0].message.content,
    });
  } catch (err) {
    console.error("❌ Lỗi gọi OpenRouter:", err.message);
    res.status(500).json({ error: "Lỗi khi gọi OpenRouter API" });
  }
});

app.listen(PORT, () => {
  console.log(`🚀 Server chạy tại: http://localhost:${PORT}`);
});
