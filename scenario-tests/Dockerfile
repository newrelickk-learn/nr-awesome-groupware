FROM mcr.microsoft.com/playwright:v1.49.0-noble

WORKDIR /app

COPY package.json ./
RUN npm install && npx playwright install chromium

COPY . .

RUN mkdir -p /results

ENV BASE_URL=http://awesome-groupware
ENV INTERVAL_MINUTES=60
ENV SCENARIO_WORKERS=10

CMD ["node", "run-loop.js"]
