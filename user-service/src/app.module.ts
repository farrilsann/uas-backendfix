import { Module } from '@nestjs/common';
import { RabbitMQModule } from '@golevelup/nestjs-rabbitmq';
import { AuthModule } from './auth/auth.module';

@Module({
  imports: [
    AuthModule,
    RabbitMQModule.forRoot({
      exchanges: [
        {
          name: 'order_exchange',
          type: 'topic',
        },
      ],
      uri: 'amqp://guest:guest@localhost:5672',
    }),
  ],
})
export class AppModule {}
